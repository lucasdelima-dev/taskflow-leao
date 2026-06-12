<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use InvalidArgumentException;
use TaskFlow\Domain\Repositories\ScheduleRepositoryInterface;

final class CreateScheduleUseCase
{
    public function __construct(private readonly ScheduleRepositoryInterface $schedules)
    {
    }

    /** @param array<string, mixed> $input */
    /** @return array<string, mixed> */
    public function execute(array $input): array
    {
        $date = (string) ($input['schedule_date'] ?? '');
        if ($date === '') {
            throw new InvalidArgumentException('schedule_date is required');
        }

        $status = (string) ($input['status'] ?? 'draft');
        if (!in_array($status, ['draft', 'sent', 'cancelled'], true)) {
            throw new InvalidArgumentException('Invalid schedule status');
        }

        return $this->schedules->create([
            'schedule_date' => $date,
            'status' => $status,
            'created_by' => $input['created_by'] ?? null,
            'sent_at' => $input['sent_at'] ?? null,
        ]);
    }
}
