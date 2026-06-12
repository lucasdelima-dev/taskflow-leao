<?php

declare(strict_types=1);

namespace TaskFlow\Domain\Repositories;

interface MessageDispatchRepositoryInterface
{
    /** @return array<int, array<string, mixed>> */
    public function findPending(int $limit = 50): array;

    public function markSent(int $id, ?string $externalMessageId = null): void;

    public function markFailed(int $id, string $errorMessage): void;
}
