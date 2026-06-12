<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use InvalidArgumentException;
use TaskFlow\Domain\Repositories\TaskRepositoryInterface;

final class UpdateTaskUseCase
{
    public function __construct(private readonly TaskRepositoryInterface $tasks)
    {
    }

    /** @param array<string, mixed> $input */
    /** @return array<string, mixed>|null */
    public function execute(int $id, array $input): ?array
    {
        if ($id <= 0) {
            throw new InvalidArgumentException('Invalid task id');
        }

        $current = $this->tasks->findById($id);
        if ($current === null) {
            return null;
        }

        $title = trim((string) ($input['title'] ?? $current['title'] ?? ''));
        if ($title === '') {
            throw new InvalidArgumentException('Task title is required');
        }

        $priority = (string) ($input['priority'] ?? $current['priority'] ?? 'normal');
        if (!in_array($priority, ['low', 'normal', 'high'], true)) {
            throw new InvalidArgumentException('Invalid task priority');
        }

        return $this->tasks->update($id, [
            'title' => $title,
            'description' => $input['description'] ?? $current['description'] ?? null,
            'category' => $input['category'] ?? $current['category'] ?? null,
            'priority' => $priority,
            'estimated_minutes' => array_key_exists('estimated_minutes', $input)
                ? ($input['estimated_minutes'] === null ? null : (int) $input['estimated_minutes'])
                : ($current['estimated_minutes'] ?? null),
            'active' => array_key_exists('active', $input) ? (bool) $input['active'] : (bool) ($current['active'] ?? true),
        ]);
    }
}
