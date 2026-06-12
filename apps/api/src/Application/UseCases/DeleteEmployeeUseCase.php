<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use InvalidArgumentException;
use TaskFlow\Domain\Repositories\EmployeeRepositoryInterface;

final class DeleteEmployeeUseCase
{
    public function __construct(private readonly EmployeeRepositoryInterface $employees)
    {
    }

    public function execute(int $id): bool
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Invalid employee id');
        }

        return $this->employees->delete($id);
    }
}
