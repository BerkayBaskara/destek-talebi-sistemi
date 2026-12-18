<?php

declare(strict_types=1);

namespace Tests\Support;

use App\Core\Storage\Database;
use App\Core\Storage\Installer;
use App\Core\Storage\PdoStore;

/**
 * Testler ayrı veritabanında (destek_talebi_test) çalışır; canlı veriye ASLA dokunmaz.
 * Şema süreç başına bir kez kurulur; her test başında tablolar boşaltılır (reset).
 */
final class TestDatabase
{
    private static bool $ready = false;

    /** @return array{host: string, port: int, name: string, user: string, pass: string, charset: string} */
    public static function config(): array
    {
        $config = Database::config(dirname(__DIR__, 2));
        $config['name'] = 'destek_talebi_test'; // ne olursa olsun canlı veritabanı kullanılmaz

        return $config;
    }

    /** Yeni bir bağlantıyla depo döner (veriyi silmez; aynı testte birden çok depo aynı veriyi görür). */
    public static function connect(): PdoStore
    {
        if (!self::$ready) {
            (new Installer(dirname(__DIR__, 2), self::config()))->install(false);
            self::$ready = true;
        }

        $pdo = Database::connect(self::config());
        // Depo birim testleri sahte kimlikli kayıtlar yazar; yabancı anahtarlar şema + özellik testleriyle ayrıca sınanır (docs/test-raporu.md).
        $pdo->exec('SET FOREIGN_KEY_CHECKS = 0');

        return new PdoStore($pdo);
    }

    /** Bütün tabloları boşaltır ve boş bir depo döner. */
    public static function fresh(): PdoStore
    {
        $store = self::connect();
        $store->truncateAll();

        return $store;
    }

    public static function reset(): void
    {
        self::fresh();
    }
}
