<?php

declare(strict_types=1);

namespace App\Core\Storage;

use PDO;
use PDOException;

/**
 * Veritabanını kurar: (yoksa) veritabanını oluşturur, database/schema.sql ve database/seed.sql dosyalarını sırayla çalıştırır.
 * Hem bin/kur.php (elle kurulum) hem de ilk istekte public/index.php (otomatik kurulum) bunu kullanır.
 */
final class Installer
{
    /** @param array{host: string, port: int, name: string, user: string, pass: string, charset: string} $config */
    public function __construct(private readonly string $rootDir, private readonly array $config)
    {
    }

    /** Veritabanı var, "users" tablosu var ve içinde en az bir kullanıcı var mı? */
    public function isInstalled(): bool
    {
        try {
            $pdo = Database::connect($this->config);
            $pdo->query('SELECT 1 FROM `users` LIMIT 1');

            return (int) $pdo->query('SELECT COUNT(*) FROM `users`')->fetchColumn() > 0;
        } catch (StorageException|PDOException) {
            return false;
        }
    }

    /** @return array{statements: int} */
    public function install(bool $withSeed = true): array
    {
        $name = $this->config['name'];
        if (preg_match('/^[A-Za-z0-9_]+$/', $name) !== 1) {
            throw new StorageException('Geçersiz veritabanı adı: ' . $name);
        }

        $server = Database::connectServer($this->config);
        $server->exec('CREATE DATABASE IF NOT EXISTS `' . $name . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');

        $pdo = Database::connect($this->config);
        $count = $this->runFile($pdo, $this->rootDir . '/database/schema.sql');
        if ($withSeed) {
            $count += $this->runFile($pdo, $this->rootDir . '/database/seed.sql');
        }

        return ['statements' => $count];
    }

    public function runFile(PDO $pdo, string $file): int
    {
        $sql = @file_get_contents($file);
        if ($sql === false) {
            throw new StorageException('SQL dosyası okunamadı: ' . $file);
        }

        $count = 0;
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');
        try {
            foreach (self::split($sql) as $statement) {
                if (preg_match('/^\s*(CREATE\s+DATABASE|USE)\b/i', $statement) === 1) {
                    continue; // veritabanı adı config/database.php'den gelir
                }
                try {
                    $pdo->exec($statement);
                } catch (PDOException $e) {
                    throw new StorageException(basename($file) . ' çalıştırılamadı: ' . $e->getMessage(), 0, $e);
                }
                $count++;
            }
        } finally {
            $pdo->exec('SET FOREIGN_KEY_CHECKS = 1');
        }

        return $count;
    }

    /**
     * SQL metnini ';' ile ifadelere böler (tırnak içindeki ; ve -- satır yorumları dikkate alınır).
     *
     * @return list<string>
     */
    public static function split(string $sql): array
    {
        $out = [];
        $buf = '';
        $quote = null;
        $len = strlen($sql);
        for ($i = 0; $i < $len; $i++) {
            $c = $sql[$i];
            if ($quote !== null) {
                $buf .= $c;
                if ($c === '\\' && $i + 1 < $len) {
                    $buf .= $sql[++$i];
                } elseif ($c === $quote) {
                    $quote = null;
                }
                continue;
            }
            if ($c === '-' && ($sql[$i + 1] ?? '') === '-' && in_array($sql[$i + 2] ?? ' ', [' ', "\t", "\n", "\r"], true)) {
                while ($i < $len && $sql[$i] !== "\n") {
                    $i++;
                }
                $buf .= "\n";
                continue;
            }
            if ($c === "'" || $c === '"' || $c === '`') {
                $quote = $c;
                $buf .= $c;
                continue;
            }
            if ($c === ';') {
                if (trim($buf) !== '') {
                    $out[] = trim($buf);
                }
                $buf = '';
                continue;
            }
            $buf .= $c;
        }
        if (trim($buf) !== '') {
            $out[] = trim($buf);
        }

        return $out;
    }
}
