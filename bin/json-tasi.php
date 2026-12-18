<?php

declare(strict_types=1);

/*
 * Aşama 2 -> Aşama 3 veri taşıma: eski JSON tablolarını (varsayılan database/eski-json) MySQL'e aktarır.
 *   php bin/json-tasi.php [klasör]
 * Önce şemayı kurar (php bin/kur.php --bos), sonra her tablo.json dosyasını kimlikleriyle birlikte yazar.
 * DİKKAT: hedef veritabanındaki mevcut veri silinir.
 */

use App\Core\Storage\Database;
use App\Core\Storage\Installer;
use App\Core\Storage\PdoStore;

$root = dirname(__DIR__);
require $root . '/vendor/autoload.php';

$dir = $argv[1] ?? $root . '/database/eski-json';
$config = Database::config($root);
(new Installer($root, $config))->install(false);
$store = new PdoStore(Database::connect($config));

$data = [];
foreach (glob($dir . '/*.json') ?: [] as $file) {
    $table = basename($file, '.json');
    if ($table === '_sequences') {
        continue; // AUTO_INCREMENT artık veritabanında
    }
    $rows = json_decode((string) file_get_contents($file), true, 512, JSON_THROW_ON_ERROR);
    if (is_array($rows) && array_is_list($rows)) {
        $data[$table] = $rows;
    }
}
$store->restore($data);

// (restore id'leri elle yazar; MySQL AUTO_INCREMENT sayacını kendiliğinden ilerletir.)
foreach ($data as $table => $rows) {
    echo sprintf("  %-20s %d satır\n", $table, count($rows));
}
echo "Taşıma tamam.\n";
