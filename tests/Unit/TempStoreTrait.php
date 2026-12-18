<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Core\Storage\PdoStore;
use PHPUnit\Framework\Attributes\Before;
use Tests\Support\TestDatabase;

/** Her test için boş tablolarla temiz test veritabanı (destek_talebi_test); dosya gerektiren testler için geçici klasör. */
trait TempStoreTrait
{
    private string $tempDir;

    #[Before]
    protected function resetTestDatabase(): void
    {
        TestDatabase::reset();
    }

    private function makeStore(): PdoStore
    {
        $this->tempDir = sys_get_temp_dir() . '/ts_' . bin2hex(random_bytes(4));
        mkdir($this->tempDir, 0775, true);

        return TestDatabase::connect();
    }

    protected function tearDown(): void
    {
        if (isset($this->tempDir) && is_dir($this->tempDir)) {
            foreach (glob($this->tempDir . '/*') ?: [] as $file) {
                unlink($file);
            }
            rmdir($this->tempDir);
        }
    }
}
