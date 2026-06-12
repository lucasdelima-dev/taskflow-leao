<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use TaskFlow\Domain\Repositories\EmployeeRepositoryInterface;

final class ListEmployeesUseCase
{
    public function __construct(private readonly EmployeeRepositoryInterface $employees)
    {
    }

    /** @return array<int, array<string, mixed>> */
    public function execute(): array
    {
        return $this->employees->all();
    }
}
