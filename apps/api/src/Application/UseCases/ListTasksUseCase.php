<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use TaskFlow\Domain\Repositories\TaskRepositoryInterface;

final class ListTasksUseCase
{
    public function __construct(private readonly TaskRepositoryInterface $tasks)
    {
    }

    /** @return array<int, array<string, mixed>> */
    public function execute(): array
    {
        return $this->tasks->all();
    }
}
