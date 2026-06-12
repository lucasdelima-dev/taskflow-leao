<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use InvalidArgumentException;
use TaskFlow\Domain\Repositories\EmployeeRepositoryInterface;

final class CreateEmployeeUseCase
{
    public function __construct(private readonly EmployeeRepositoryInterface $employees)
    {
    }

    /** @param array<string, mixed> $input */
    /** @return array<string, mixed> */
    public function execute(array $input): array
    {
        $name = trim((string) ($input['name'] ?? ''));
        if ($name == '') {
            throw new InvalidArgumentException('Employee name is required');
        }

        return $this->employees->create([
            'name' => $name,
            'telegram_chat_id' => $input['telegram_chat_id'] ?? null,
            'telegram_link_code' => $input['telegram_link_code'] ?? null,
            'phone' => $input['phone'] ?? null,
            'role' => $input['role'] ?? null,
            'department' => $input['department'] ?? null,
            'active' => isset($input['active']) ? (bool) $input['active'] : true,
        ]);
    }
}
