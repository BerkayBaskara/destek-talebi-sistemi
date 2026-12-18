<?php

declare(strict_types=1);

/*
 * Veritabanı sunucusunu bulur (baslat.bat tarafından kullanılır).
 *   php bin/baglanti-bul.php
 * DB_PORT ortam değişkeni verilmişse yalnız o port denenir; verilmemişse sırayla
 * config/database.php'deki port, 3306, 3307 ve 3308 denenir (WAMP'ta MySQL ve MariaDB
 * farklı portlarda çalışabilir). Bağlanılan ilk port için tek satır yazar:
 *   BAGLANTI <port> <kurulu|bos> <sunucu-sürümü>
 * Hiçbir porta bağlanılamazsa nedenleri standart hataya yazar ve 1 ile çıkar.
 */

use App\Core\Storage\Database;
use App\Core\Storage\Installer;
use App\Core\Storage\StorageException;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$config = Database::config($root);
$envPort = getenv('DB_PORT');
$ports = $envPort !== false && $envPort !== ''
    ? [(int) $envPort]
    : array_values(array_unique([$config['port'], 3306, 3307, 3308]));

$errors = [];
foreach ($ports as $port) {
    $try = array_merge($config, ['port' => $port]);
    try {
        $server = Database::connectServer($try);
        $version = (string) $server->query('SELECT VERSION()')->fetchColumn();
        $state = (new Installer($root, $try))->isInstalled() ? 'kurulu' : 'bos';
        echo "BAGLANTI {$port} {$state} " . str_replace(' ', '_', $version) . "\n";
        exit(0);
    } catch (StorageException $e) {
        $errors[] = "  port {$port}: " . ($e->getPrevious()?->getMessage() ?? $e->getMessage());
    }
}

fwrite(STDERR, "Hiçbir veritabanı sunucusuna bağlanılamadı ({$config['user']}@{$config['host']}):\n" . implode("\n", $errors) . "\n");
exit(1);
