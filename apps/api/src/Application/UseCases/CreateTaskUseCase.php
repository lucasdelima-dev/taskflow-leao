<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use InvalidArgumentException;
use TaskFlow\Domain\Repositories\TaskRepositoryInterface;

final class CreateTaskUseCase
{
    public function __construct(private readonly TaskRepositoryInterface $tasks)
    {
    }

    /** @param array<string, mixed> $input */
    /** @return array<string, mixed> */
    public function execute(array $input): array
    {
        $title = trim((string) ($input['title'] ?? ''));
        if ($title === '') {
            throw new InvalidArgumentException('Task title is required');
        }

        return $this->tasks->create([
            'title' => $title,
            'description' => $input['description'] ?? null,
            'category' => $input['category'] ?? null,
            'priority' => $input['priority'] ?? 'normal',
            'estimated_minutes' => isset($input['estimated_minutes']) ? (int) $input['estimated_minutes'] : null,
            'active' => isset($input['active']) ? (bool) $input['active'] : true,
        ]);
    }
}
