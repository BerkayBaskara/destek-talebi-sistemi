<?php

declare(strict_types=1);

/*
 * Veritabanı kurulumu:  php bin/kur.php          -> şema + hazır veri (seed)
 *                       php bin/kur.php --bos    -> yalnız şema (boş tablolar)
 * Ayarlar: config/database.php (varsayılan root / şifresiz). Betik tekrar çalıştırılabilir: tabloları sıfırlar.
 */

use App\Core\Storage\Database;
use App\Core\Storage\Installer;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

try {
    $config = Database::config($root);
    $withSeed = !in_array('--bos', $argv, true);
    $installer = new Installer($root, $config);
    $result = $installer->install($withSeed);

    $pdo = Database::connect($config);
    echo "Veritabanı hazır: {$config['name']} @ {$config['host']}:{$config['port']} (kullanıcı: {$config['user']})\n";
    echo "Çalıştırılan SQL ifadesi: {$result['statements']}\n";
    foreach (['users', 'categories', 'tickets', 'replies', 'notifications'] as $t) {
        echo sprintf("  %-14s %d satır\n", $t, (int) $pdo->query("SELECT COUNT(*) FROM `$t`")->fetchColumn());
    }
    if ($withSeed) {
        echo "\nÖrnek giriş hesapları (şifre hepsi için: Destek2026!):\n";
        foreach ($pdo->query("SELECT customer_no, role, name, surname FROM users WHERE customer_no IN ('Y000001','P000001','M100001')") as $u) {
            echo sprintf("  %-8s %-9s %s %s\n", $u['customer_no'], $u['role'], $u['name'], $u['surname']);
        }
    }
    echo "\nBaşlatmak için:  php -S localhost:8000 -t public public/index.php\n";
} catch (Throwable $e) {
    fwrite(STDERR, "HATA: " . $e->getMessage() . "\nMySQL/MariaDB çalışıyor mu? (WAMP simgesi yeşil mi? XAMPP'ta MySQL 'Start'.) Port 3306 değilse DB_PORT ile verin; Windows'ta baslat.bat portu kendisi bulur.\n");
    exit(1);
}
