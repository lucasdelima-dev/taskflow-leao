<?php

declare(strict_types=1);

namespace TaskFlow\Domain\Repositories;

interface UserRepositoryInterface
{
    /** @return array<string, mixed>|null */
    public function findByEmail(string $email): ?array;

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array;

    /** @return array<string, mixed> */
    public function create(string $name, string $email, string $passwordHash, string $role): array;
}
