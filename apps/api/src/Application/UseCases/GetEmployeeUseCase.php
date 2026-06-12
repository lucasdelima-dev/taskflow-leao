<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use TaskFlow\Domain\Repositories\EmployeeRepositoryInterface;

final class GetEmployeeUseCase
{
    public function __construct(private readonly EmployeeRepositoryInterface $employees)
    {
    }

    /** @return array<string, mixed>|null */
    public function execute(int $id): ?array
    {
        return $id > 0 ? $this->employees->findById($id) : null;
    }
}
