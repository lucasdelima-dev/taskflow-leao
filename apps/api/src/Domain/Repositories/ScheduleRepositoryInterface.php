<?php

declare(strict_types=1);

namespace TaskFlow\Domain\Repositories;

interface ScheduleRepositoryInterface
{
    /** @return array<int, array<string, mixed>> */
    public function all(): array;

    /** @return array<string, mixed>|null */
    public function findWithItems(int $id): ?array;

    /** @param array<string, mixed> $data */
    /** @return array<string, mixed> */
    public function create(array $data): array;
}
