<?php

declare(strict_types=1);

namespace App\Core\Storage;

/**
 * Depo katmanının tek sözleşmesi. MySQL / MariaDB üzerindeki PdoStore bunu uygular.
 * Depo sınıfları (Mysql*Repository) yalnız bu arayüze bağlıdır.
 */
interface StoreInterface
{
    /** @return list<array<string, mixed>> */
    public function all(string $table): array;

    /** @return array<string, mixed>|null */
    public function find(string $table, int $id): ?array;

    /** @param array<string, mixed> $row */
    public function insert(string $table, array $row): int;

    /** @param array<string, mixed> $changes */
    public function update(string $table, int $id, array $changes): void;

    public function delete(string $table, int $id): void;

    /**
     * Verilen tabloları (alfabetik sırayla) kilitleyip $fn'i tek veritabanı işlemi (transaction) içinde çalıştırır.
     * $fn hata fırlatırsa işlem geri alınır (ROLLBACK).
     *
     * @template T
     * @param list<string> $tables
     * @param callable(StoreInterface): T $fn
     * @return T
     */
    public function transaction(array $tables, callable $fn): mixed;
}
