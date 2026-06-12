<?php

declare(strict_types=1);

namespace TaskFlow\Tests\Fakes;

use TaskFlow\Domain\Repositories\ScheduleItemDispatchRepositoryInterface;

final class InMemoryScheduleItemDispatchRepository implements ScheduleItemDispatchRepositoryInterface
{
    private int $nextId = 1;

    public function createForSchedule(int $scheduleId, array $items): array
    {
        $created = [];

        foreach ($items as $item) {
            $created[] = [
                'id' => $this->nextId++,
                'schedule_id' => $scheduleId,
                'employee_id' => (int) $item['employee_id'],
                'task_id' => (int) $item['task_id'],
                'start_time' => $item['start_time'] ?? null,
                'end_time' => $item['end_time'] ?? null,
                'notes' => $item['notes'] ?? null,
                'status' => 'queued',
            ];
        }

        return $created;
    }
}
