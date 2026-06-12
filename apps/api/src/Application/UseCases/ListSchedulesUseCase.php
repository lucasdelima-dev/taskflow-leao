<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use TaskFlow\Domain\Repositories\ScheduleRepositoryInterface;

final class ListSchedulesUseCase
{
    public function __construct(private readonly ScheduleRepositoryInterface $schedules)
    {
    }

    /** @return array<int, array<string, mixed>> */
    public function execute(): array
    {
        return $this->schedules->all();
    }
}
