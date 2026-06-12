<?php

declare(strict_types=1);

namespace TaskFlow\Domain\Repositories;

interface ScheduleItemDispatchRepositoryInterface
{
    /**
     * @param array<int, array<string, mixed>> $items
     * @return array<int, array<string, mixed>>
     */
    public function createForSchedule(int $scheduleId, array $items): array;
}
