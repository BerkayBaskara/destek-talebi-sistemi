<?php

declare(strict_types=1);

namespace App\Repository\Mysql;

use App\Core\Storage\StoreInterface;
use App\Repository\AttemptRepositoryInterface;

/** attempts tablosu: anahtar (ör. "reset:M100001") ve zaman damgası. */
final class MysqlAttemptRepository implements AttemptRepositoryInterface
{
    private const TABLE = 'attempts';

    /** attempts.key sütununun uzunluğu (VARCHAR(190)). */
    private const KEY_MAX = 190;

    public function __construct(private readonly StoreInterface $store)
    {
    }

    /**
     * Sütuna sığmayan anahtar (ör. 2000 karakterlik müşteri numarası denemesi) sabit uzunlukta özete çevrilir;
     * böylece kayıt reddedilmez ve aynı değer yine aynı anahtara sayılır.
     */
    private static function normalize(string $key): string
    {
        return mb_strlen($key, 'UTF-8') <= self::KEY_MAX ? $key : 'sha256:' . hash('sha256', $key);
    }

    public function record(string $key, int $at): void
    {
        $this->store->insert(self::TABLE, ['key' => self::normalize($key), 'at' => $at]);
    }

    public function countSince(string $key, int $since): int
    {
        $key = self::normalize($key);
        $count = 0;
        foreach ($this->store->all(self::TABLE) as $row) {
            if (($row['key'] ?? null) === $key && (int) ($row['at'] ?? 0) >= $since) {
                $count++;
            }
        }

        return $count;
    }

    public function clear(string $key): void
    {
        $key = self::normalize($key);
        $this->store->transaction([self::TABLE], function (StoreInterface $store) use ($key): void {
            foreach ($store->all(self::TABLE) as $row) {
                if (($row['key'] ?? null) === $key) {
                    $store->delete(self::TABLE, (int) $row['id']);
                }
            }
        });
    }
}
