<?php

declare(strict_types=1);

namespace App\Core\Storage;

use DateTimeImmutable;
use DateTimeZone;
use JsonException;
use PDO;
use PDOException;

/**
 * Veri deposu: MySQL / MariaDB üzerinde PDO (hazır ifadeler = SQL enjeksiyonuna karşı).
 * Depo sınıfları (Mysql*Repository) eskisi gibi dizi (satır) alıp verir; tür dönüşümleri burada yapılır:
 *  - TINYINT(1) <-> bool, JSON sütunu <-> dizi, DATETIME <-> ISO-8601 metni (Europe/Istanbul, +03:00).
 *
 * Eşzamanlılık: transaction() = BEGIN + SELECT ... FOR UPDATE (tablolar alfabetik sırayla) + COMMIT/ROLLBACK.
 * İki istek aynı kaydı aynı anda "alamaz"; kilit çakışmasında (deadlock) işlem en çok 3 kez yeniden denenir.
 */
final class PdoStore implements StoreInterface
{
    private const BOOLS = ['active', 'required', 'works', 'is_question', 'awaiting_admin'];
    private const JSONS = ['keywords', 'options', 'extra_fields', 'old_value', 'new_value'];
    private const DATETIMES = [
        'created_at', 'deadline', 'original_deadline', 'resolved_at', 'hold_until', 'paused_at', 'question_due_at',
        'warned_at', 'breach_handled_at', 'compliance_deadline', 'read_at', 'changed_at', 'last_login_at', 'uploaded_at',
    ];

    private int $depth = 0;
    private readonly DateTimeZone $tz;

    public function __construct(private readonly PDO $pdo)
    {
        $this->tz = new DateTimeZone('Europe/Istanbul');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // Boş tablolarda "gap lock" kaynaklı gereksiz deadlock olmasın diye:
        $this->pdo->exec('SET SESSION TRANSACTION ISOLATION LEVEL READ COMMITTED');
    }

    public function pdo(): PDO
    {
        return $this->pdo;
    }

    /** @return list<array<string, mixed>> */
    public function all(string $table): array
    {
        $rows = $this->query('SELECT * FROM ' . $this->ident($table) . ' ORDER BY `id`');

        return array_map(fn (array $row): array => $this->fromDb($row), $rows);
    }

    /** @return array<string, mixed>|null */
    public function find(string $table, int $id): ?array
    {
        $rows = $this->query('SELECT * FROM ' . $this->ident($table) . ' WHERE `id` = ?', [$id]);

        return $rows === [] ? null : $this->fromDb($rows[0]);
    }

    /** @param array<string, mixed> $row */
    public function insert(string $table, array $row): int
    {
        $row = $this->toDb($row);
        if ($row === []) {
            $sql = 'INSERT INTO ' . $this->ident($table) . ' () VALUES ()';
        } else {
            $cols = implode(',', array_map(fn (string $c): string => $this->ident($c), array_keys($row)));
            $marks = implode(',', array_fill(0, count($row), '?'));
            $sql = 'INSERT INTO ' . $this->ident($table) . " ($cols) VALUES ($marks)";
        }
        $this->exec($sql, array_values($row));

        return isset($row['id']) ? (int) $row['id'] : (int) $this->pdo->lastInsertId();
    }

    /** @param array<string, mixed> $changes */
    public function update(string $table, int $id, array $changes): void
    {
        unset($changes['id']);
        $changes = $this->toDb($changes);
        if ($changes === []) {
            if ($this->find($table, $id) === null) {
                throw new StorageException(sprintf('Kayıt bulunamadı: %s #%d', $table, $id));
            }

            return;
        }
        $set = implode(',', array_map(fn (string $c): string => $this->ident($c) . ' = ?', array_keys($changes)));
        $count = $this->exec('UPDATE ' . $this->ident($table) . " SET $set WHERE `id` = ?", [...array_values($changes), $id]);
        if ($count === 0) {
            throw new StorageException(sprintf('Kayıt bulunamadı: %s #%d', $table, $id));
        }
    }

    public function delete(string $table, int $id): void
    {
        $this->exec('DELETE FROM ' . $this->ident($table) . ' WHERE `id` = ?', [$id]);
    }

    /**
     * @template T
     * @param list<string> $tables
     * @param callable(StoreInterface): T $fn
     * @return T
     */
    public function transaction(array $tables, callable $fn): mixed
    {
        $tables = array_values(array_unique($tables));
        sort($tables);

        if ($this->depth > 0) { // iç içe çağrı: dış işlemin içinde çalışır, eksik tabloları da kilitler
            $this->depth++;
            try {
                $this->lock($tables);

                return $fn($this);
            } finally {
                $this->depth--;
            }
        }

        for ($attempt = 1;; $attempt++) {
            $this->pdo->beginTransaction();
            $this->depth = 1;
            try {
                $this->lock($tables);
                $result = $fn($this);
                $this->pdo->commit();

                return $result;
            } catch (\Throwable $e) {
                if ($this->pdo->inTransaction()) {
                    $this->pdo->rollBack();
                }
                if ($attempt < 3 && $this->isDeadlock($e)) {
                    usleep(random_int(10_000, 60_000));
                    continue;
                }
                throw $e;
            } finally {
                $this->depth = 0;
            }
        }
    }

    // ----- Yedek / geri yükleme (BackupService için) -----

    /** @return list<string> */
    public function tableNames(): array
    {
        $names = array_map(static fn (array $r): string => (string) array_values($r)[0], $this->query('SHOW TABLES'));
        sort($names);

        return $names;
    }

    /** @return array<string, list<array<string, mixed>>> */
    public function dump(): array
    {
        $out = [];
        foreach ($this->tableNames() as $t) {
            $out[$t] = $this->all($t);
        }

        return $out;
    }

    /**
     * Tüm tabloları verilen veriyle değiştirir (tek işlemde; hata olursa hiçbir şey değişmez).
     *
     * @param array<string, list<array<string, mixed>>> $data
     */
    public function restore(array $data): void
    {
        $known = $this->tableNames();
        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        try {
            $this->pdo->beginTransaction();
            try {
                foreach ($known as $t) {
                    $this->exec('DELETE FROM ' . $this->ident($t));
                }
                foreach ($data as $t => $rows) {
                    if (!in_array($t, $known, true)) {
                        continue;
                    }
                    foreach ($rows as $row) {
                        $this->insert($t, $row);
                    }
                }
                $this->pdo->commit();
            } catch (\Throwable $e) {
                if ($this->pdo->inTransaction()) {
                    $this->pdo->rollBack();
                }
                throw $e;
            }
        } finally {
            $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        }
    }

    /** Test yardımcısı: bütün tabloları boşaltır. */
    public function truncateAll(): void
    {
        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        foreach ($this->tableNames() as $t) {
            $this->pdo->exec('TRUNCATE TABLE ' . $this->ident($t));
        }
        $this->pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
    }

    // ----- iç yardımcılar -----

    /** @param list<string> $tables */
    private function lock(array $tables): void
    {
        foreach ($tables as $table) {
            $this->query('SELECT `id` FROM ' . $this->ident($table) . ' ORDER BY `id` FOR UPDATE');
        }
    }

    private function isDeadlock(\Throwable $e): bool
    {
        $code = $e instanceof PDOException ? (int) ($e->errorInfo[1] ?? 0) : 0;

        return $code === 1213 || $code === 1205;
    }

    private function ident(string $name): string
    {
        if (preg_match('/^[a-z_]+$/', $name) !== 1) {
            throw new StorageException('Geçersiz tablo/sütun adı: ' . $name);
        }

        return '`' . $name . '`';
    }

    /**
     * @param list<mixed> $params
     * @return list<array<string, mixed>>
     */
    private function query(string $sql, array $params = []): array
    {
        try {
            $st = $this->pdo->prepare($sql);
            $st->execute($params);

            /** @var list<array<string, mixed>> */
            return $st->fetchAll(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw $this->wrap($e);
        }
    }

    /** @param list<mixed> $params */
    private function exec(string $sql, array $params = []): int
    {
        try {
            $st = $this->pdo->prepare($sql);
            $st->execute($params);

            return $st->rowCount();
        } catch (PDOException $e) {
            throw $this->wrap($e);
        }
    }

    private function wrap(PDOException $e): \Throwable
    {
        $code = (int) ($e->errorInfo[1] ?? 0);

        return in_array($code, [1213, 1205], true) ? $e : new StorageException('Veritabanı hatası: ' . $e->getMessage(), 0, $e);
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function toDb(array $row): array
    {
        foreach ($row as $col => $value) {
            if ($value === null) {
                continue;
            }
            if (in_array($col, self::BOOLS, true)) {
                $row[$col] = $value ? 1 : 0;
            } elseif (in_array($col, self::JSONS, true)) {
                try {
                    $row[$col] = is_string($value) ? $value : json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
                } catch (JsonException $e) {
                    throw new StorageException('JSON alanı yazılamadı: ' . $col, 0, $e);
                }
            } elseif (in_array($col, self::DATETIMES, true) && is_string($value)) {
                $row[$col] = (new DateTimeImmutable($value))->setTimezone($this->tz)->format('Y-m-d H:i:s');
            }
        }

        return $row;
    }

    /**
     * @param array<string, mixed> $row
     * @return array<string, mixed>
     */
    private function fromDb(array $row): array
    {
        foreach ($row as $col => $value) {
            if ($value === null) {
                continue;
            }
            if (in_array($col, self::BOOLS, true)) {
                $row[$col] = (bool) $value;
            } elseif (in_array($col, self::JSONS, true)) {
                $row[$col] = is_string($value) ? json_decode($value, true) : $value;
            } elseif (in_array($col, self::DATETIMES, true) && is_string($value)) {
                $row[$col] = (new DateTimeImmutable($value, $this->tz))->format('c');
            }
        }

        return $row;
    }
}
