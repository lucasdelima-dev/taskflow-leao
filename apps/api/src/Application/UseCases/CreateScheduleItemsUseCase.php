<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use InvalidArgumentException;
use TaskFlow\Domain\Repositories\ScheduleItemDispatchRepositoryInterface;

final class CreateScheduleItemsUseCase
{
    public function __construct(private readonly ScheduleItemDispatchRepositoryInterface $dispatchRepository)
    {
    }

    /**
     * @param array<string, mixed> $input
     * @return array<int, array<string, mixed>>
     */
    public function execute(int $scheduleId, array $input): array
    {
        if ($scheduleId <= 0) {
            throw new InvalidArgumentException('Invalid schedule id');
        }

        $items = $input['items'] ?? null;
        if (!is_array($items) || $items === []) {
            throw new InvalidArgumentException('items is required and must be a non-empty array');
        }

        foreach ($items as $index => $item) {
            if (!is_array($item)) {
                throw new InvalidArgumentException(sprintf('items[%d] must be an object', $index));
            }

            if (!isset($item['employee_id']) || (int) $item['employee_id'] <= 0) {
                throw new InvalidArgumentException(sprintf('items[%d].employee_id is required', $index));
            }

            if (!isset($item['task_id']) || (int) $item['task_id'] <= 0) {
                throw new InvalidArgumentException(sprintf('items[%d].task_id is required', $index));
            }
        }

        /** @var array<int, array<string, mixed>> $items */
        return $this->dispatchRepository->createForSchedule($scheduleId, $items);
    }
}
