<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use InvalidArgumentException;
use TaskFlow\Domain\Repositories\EmployeeRepositoryInterface;

final class UpdateEmployeeUseCase
{
    public function __construct(private readonly EmployeeRepositoryInterface $employees)
    {
    }

    /** @param array<string, mixed> $input */
    /** @return array<string, mixed>|null */
    public function execute(int $id, array $input): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Invalid employee id');
        }

        $current = $this->employees->findById($id);
        if ($current === null) {
            return null;
        }

        $name = trim((string) ($input['name'] ?? $current['name'] ?? ''));
        if ($name === '') {
            throw new InvalidArgumentException('Employee name is required');
        }

        return $this->employees->update($id, [
            'name' => $name,
            'telegram_chat_id' => $input['telegram_chat_id'] ?? $current['telegram_chat_id'] ?? null,
            'telegram_link_code' => $input['telegram_link_code'] ?? $current['telegram_link_code'] ?? null,
            'phone' => $input['phone'] ?? $current['phone'] ?? null,
            'role' => $input['role'] ?? $current['role'] ?? null,
            'department' => $input['department'] ?? $current['department'] ?? null,
            'active' => array_key_exists('active', $input) ? (bool) $input['active'] : (bool) ($current['active'] ?? true),
        ]);
    }
}
