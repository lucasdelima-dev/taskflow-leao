<?php

declare(strict_types=1);

namespace TaskFlow\Tests\Fakes;

use TaskFlow\Domain\Repositories\TaskRepositoryInterface;

final class InMemoryTaskRepository implements TaskRepositoryInterface
{
    /** @var array<int, array<string, mixed>> */
    private array $items = [];
    private int $nextId = 1;

    public function all(): array
    {
        return array_values(array_reverse($this->items));
    }

    public function findById(int $id): ?array
    {
        foreach ($this->items as $item) {
            if ((int) $item['id'] === $id) {
                return $item;
            }
        }

        return null;
    }

    public function create(array $data): array
    {
        $item = [
            'id' => $this->nextId++,
            'title' => $data['title'],
            'description' => $data['description'],
            'category' => $data['category'],
            'priority' => $data['priority'],
            'estimated_minutes' => $data['estimated_minutes'],
            'active' => $data['active'],
        ];

        $this->items[] = $item;

        return $item;
    }

    public function update(int $id, array $data): ?array
    {
        foreach ($this->items as $index => $item) {
            if ((int) $item['id'] !== $id) {
                continue;
            }

            $this->items[$index] = [
                ...$item,
                'title' => $data['title'],
                'description' => $data['description'],
                'category' => $data['category'],
                'priority' => $data['priority'],
                'estimated_minutes' => $data['estimated_minutes'],
                'active' => $data['active'],
            ];

            return $this->items[$index];
        }

        return null;
    }

    public function delete(int $id): bool
    {
        foreach ($this->items as $index => $item) {
            if ((int) $item['id'] !== $id) {
                continue;
            }

            $this->items[$index]['active'] = false;
            return true;
        }

        return false;
    }
}
