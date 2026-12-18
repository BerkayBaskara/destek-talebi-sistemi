<?php

declare(strict_types=1);

/*
 * Örnek veriyi sıfırdan ÜRETİR (DemoSeeder): php bin/seed.php [--sql]
 * DİKKAT: veritabanındaki tüm veri silinir (şema yeniden kurulur).
 * --sql verilirse sonuç database/seed.sql dosyasına da yazılır (hazır veri dosyası).
 * Hazır veriyi olduğu gibi yüklemek için bunun yerine:  php bin/kur.php
 */

use App\Core\Clock\FixedClock;
use App\Core\Session\ArraySession;
use App\Core\Storage\Database;
use App\Core\Storage\Installer;
use App\Kernel;
use App\Seed\DemoSeeder;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

date_default_timezone_set('Europe/Istanbul');

$config = Database::config($root);
(new Installer($root, $config))->install(false); // boş şema

foreach (glob($root . '/storage/uploads/*') ?: [] as $file) {
    if (is_file($file)) {
        unlink($file);
    }
}

$clock = new FixedClock(new DateTimeImmutable('now', new DateTimeZone('Europe/Istanbul')));
$seeder = new DemoSeeder(new Kernel($root, $clock, new ArraySession()), $clock);
$accounts = $seeder->run();

$pdo = Database::connect($config);
$pdo->exec('DELETE FROM attempts');
$pdo->exec('DELETE FROM runtime_state');

echo "Örnek veri oluşturuldu. Tüm hesapların şifresi: " . DemoSeeder::PASSWORD . PHP_EOL . PHP_EOL;
echo str_pad('Rol', 11) . str_pad('Numara', 11) . 'Ad Soyad' . PHP_EOL;
foreach ($accounts as $account) {
    echo str_pad($account['rol'], 11) . str_pad($account['numara'], 11) . $account['ad'] . PHP_EOL;
}

if (in_array('--sql', $argv, true)) {
    passthru(PHP_BINARY . ' ' . escapeshellarg($root . '/bin/seed-uret.php'));
}
