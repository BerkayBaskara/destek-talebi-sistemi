<?php

declare(strict_types=1);

/*
 * Tek giriş noktası: tarayıcıdan gelen her istek buraya düşer.
 * Yalnız public/ klasörü dışarıya açıktır; kod, veri ve ekler bu klasörün dışındadır.
 */

use App\Core\Http\Request;
<<<<<<< HEAD
use App\Core\Storage\Database;
use App\Core\Storage\Installer;
use App\Core\Storage\StorageException;
=======
>>>>>>> origin/main
use App\Kernel;

// PHP'nin yerleşik sunucusunda (php -S) CSS/JS gibi var olan dosyaları doğrudan ver.
if (PHP_SAPI === 'cli-server') {
    $file = __DIR__ . (string) parse_url((string) ($_SERVER['REQUEST_URI'] ?? '/'), PHP_URL_PATH);
    if ($file !== __DIR__ . '/' && is_file($file)) {
        return false;
    }
}

require dirname(__DIR__) . '/vendor/autoload.php';

date_default_timezone_set('Europe/Istanbul');

<<<<<<< HEAD
$root = dirname(__DIR__);

try {
    // İlk çalıştırmada veritabanı yoksa ya da boşsa şema + hazır veri otomatik yüklenir (bin/kur.php ile aynı iş).
    $installer = new Installer($root, Database::config($root));
    if (!$installer->isInstalled()) {
        $installer->install();
    }
    $kernel = new Kernel($root);
} catch (StorageException $e) {
    http_response_code(503);
    header('Content-Type: text/html; charset=UTF-8');
    echo '<!doctype html><meta charset="utf-8"><title>Veritabanı bağlantısı yok</title>'
        . '<body style="font-family:sans-serif;max-width:640px;margin:3rem auto"><h1>Veritabanına bağlanılamadı</h1>'
        . '<p>MySQL / MariaDB çalışıyor mu? (XAMPP\'ta <b>MySQL</b> satırında <b>Start</b>.) Bağlantı ayarları: '
        . '<code>config/database.php</code> (varsayılan kullanıcı <b>root</b>, şifre yok).</p>'
        . '<p>Ya da terminalden: <code>php bin/kur.php</code></p></body>';
    exit;
}

=======
$kernel = new Kernel(dirname(__DIR__));
>>>>>>> origin/main
$kernel->handle(Request::fromGlobals())->send();
