<?php

declare(strict_types=1);

namespace TaskFlow\Tests\Fakes;

use TaskFlow\Domain\Repositories\UserRepositoryInterface;

final class InMemoryUserRepository implements UserRepositoryInterface
{
    /** @var array<int, array<string, mixed>> */
    private array $items = [];
    private int $nextId = 1;

    public function __construct()
    {
        $this->create(
            'Test Admin',
            'admin@taskflow.test',
            password_hash('admin12345', PASSWORD_DEFAULT),
            'admin',
        );
    }

    public function findByEmail(string $email): ?array
    {
        foreach ($this->items as $item) {
            if ((string) $item['email'] === strtolower($email)) {
                return $item;
            }
        }

        return null;
    }

    public function findById(int $id): ?array
    {
        foreach ($this->items as $item) {
            if ((int) $item['id'] === $id) {
                return $item;
            }
        }

        return null;
    }

    public function create(string $name, string $email, string $passwordHash, string $role): array
    {
        $item = [
            'id' => $this->nextId++,
            'name' => $name,
            'email' => strtolower($email),
            'password_hash' => $passwordHash,
            'role' => $role,
        ];

        $this->items[] = $item;

        return $item;
    }
}
