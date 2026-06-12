<?php

declare(strict_types=1);

namespace TaskFlow\Domain\Repositories;

interface EmployeeRepositoryInterface
{
    /** @return array<int, array<string, mixed>> */
    public function all(): array;

    /** @return array<string, mixed>|null */
    public function findById(int $id): ?array;

    /** @param array<string, mixed> $data */
    /** @return array<string, mixed> */
    public function create(array $data): array;

    /** @param array<string, mixed> $data */
    /** @return array<string, mixed>|null */
    public function update(int $id, array $data): ?array;

    public function delete(int $id): bool;

    /** @return array<string, mixed>|null */
    public function findActiveByTelegramLinkCode(string $linkCode): ?array;

    public function attachTelegramChatId(int $employeeId, string $chatId): void;
}
