<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use InvalidArgumentException;
use TaskFlow\Domain\Repositories\TaskRepositoryInterface;

final class DeleteTaskUseCase
{
    public function __construct(private readonly TaskRepositoryInterface $tasks)
    {
    }

    public function execute(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Invalid task id');
        }

        return $this->tasks->delete($id);
    }
}
