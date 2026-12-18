<?php

declare(strict_types=1);

namespace App\Core\Storage;

use PDO;
use PDOException;

/** PDO bağlantısını config/database.php ayarlarından kurar. */
final class Database
{
    /** PDO::MYSQL_ATTR_FOUND_ROWS (PHP 8.5'te Pdo\Mysql'e taşındı; sayı değeri sabit: 1005). */
    private const FOUND_ROWS = 1005;

    /**
     * @return array{host: string, port: int, name: string, user: string, pass: string, charset: string}
     */
    public static function config(string $rootDir): array
    {
        $file = $rootDir . '/config/database.php';
        if (!is_file($file)) {
            $file = dirname(__DIR__, 3) . '/config/database.php'; // test için geçici kök: proje ayarına dön
        }

        /** @var array{host: string, port: int, name: string, user: string, pass: string, charset: string} */
        return require $file;
    }

    /**
     * Veritabanı seçmeden sunucuya bağlanır (veritabanını oluşturmak için).
     *
     * @param array{host: string, port: int, name: string, user: string, pass: string, charset: string} $config
     */
    public static function connectServer(array $config): PDO
    {
        return self::pdo(sprintf('mysql:host=%s;port=%d;charset=%s', $config['host'], $config['port'], $config['charset']), $config);
    }

    /** @param array{host: string, port: int, name: string, user: string, pass: string, charset: string} $config */
    public static function connect(array $config): PDO
    {
        return self::pdo(sprintf('mysql:host=%s;port=%d;dbname=%s;charset=%s', $config['host'], $config['port'], $config['name'], $config['charset']), $config);
    }

    /** @param array{host: string, port: int, name: string, user: string, pass: string, charset: string} $config */
    private static function pdo(string $dsn, array $config): PDO
    {
        try {
            return new PDO($dsn, $config['user'], $config['pass'], [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
                PDO::ATTR_STRINGIFY_FETCHES => false,
                self::FOUND_ROWS => true, // UPDATE'te "eşleşen satır" sayılır (aynı değer yazılsa da 0 dönmez)
            ]);
        } catch (PDOException $e) {
            throw new StorageException('Veritabanına bağlanılamadı: ' . $e->getMessage(), 0, $e);
        }
    }
}
