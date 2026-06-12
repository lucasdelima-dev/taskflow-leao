<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use TaskFlow\Domain\Repositories\ScheduleRepositoryInterface;

final class GetScheduleUseCase
{
    public function __construct(private readonly ScheduleRepositoryInterface $schedules)
    {
    }

    /** @return array<string, mixed>|null */
    public function execute(int $id): ?array
    {
        return $id > 0 ? $this->schedules->findWithItems($id) : null;
    }
}
