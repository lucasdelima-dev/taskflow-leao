<?php

declare(strict_types=1);

namespace TaskFlow\Tests\Fakes;

use TaskFlow\Domain\Repositories\ScheduleRepositoryInterface;

final class InMemoryScheduleRepository implements ScheduleRepositoryInterface
{
    /** @var array<int, array<string, mixed>> */
    private array $items = [];
    private int $nextId = 1;

    public function all(): array
    {
        return array_values(array_reverse($this->items));
    }

    public function findWithItems(int $id): ?array
    {
        foreach ($this->items as $item) {
            if ((int) $item['id'] !== $id) {
                continue;
            }

            return [
                ...$item,
                'items' => [],
            ];
        }

        return null;
    }

    public function create(array $data): array
    {
        $item = [
            'id' => $this->nextId++,
            'schedule_date' => $data['schedule_date'],
            'status' => $data['status'],
            'created_by' => $data['created_by'],
            'sent_at' => $data['sent_at'],
        ];

        $this->items[] = $item;

        return $item;
    }
}
