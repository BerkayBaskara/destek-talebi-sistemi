<?php

declare(strict_types=1);

namespace App\Repository\Mysql;

use App\Core\Storage\StoreInterface;
use App\Model\Enum\Role;
use App\Model\User;
use App\Repository\UserRepositoryInterface;

/** users tablosu üzerinde kullanıcı deposu. */
final class MysqlUserRepository implements UserRepositoryInterface
{
    private const TABLE = 'users';

    public function __construct(private readonly StoreInterface $store)
    {
    }

    public function findById(int $id): ?User
    {
        $row = $this->store->find(self::TABLE, $id);

        return $row === null ? null : User::fromArray($row);
    }

    public function findByCustomerNo(string $customerNo): ?User
    {
        foreach ($this->store->all(self::TABLE) as $row) {
            if (($row['customer_no'] ?? null) === $customerNo) {
                return User::fromArray($row);
            }
        }

        return null;
    }

    public function findByRole(Role $role): array
    {
        $users = [];
        foreach ($this->store->all(self::TABLE) as $row) {
            if (($row['role'] ?? null) === $role->value) {
                $users[] = User::fromArray($row);
            }
        }

        return $users;
    }

    public function save(User $user): User
    {
        $data = $user->toArray();
        unset($data['id']);

        if ($user->id === null) {
            $user->id = $this->store->insert(self::TABLE, $data);
        } else {
            $this->store->update(self::TABLE, $user->id, $data);
        }

        return $user;
    }

    public function recordLogin(int $userId, \DateTimeImmutable $at): void
    {
        $this->store->update(self::TABLE, $userId, ['last_login_at' => $at->format(DATE_ATOM)]);
    }
}
