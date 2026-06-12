<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use TaskFlow\Domain\Repositories\TaskRepositoryInterface;

final class GetTaskUseCase
{
    public function __construct(private readonly TaskRepositoryInterface $tasks)
    {
    }

    /** @return array<string, mixed>|null */
    public function execute(int $id): ?array
    {
        return $id > 0 ? $this->tasks->findById($id) : null;
    }
}
