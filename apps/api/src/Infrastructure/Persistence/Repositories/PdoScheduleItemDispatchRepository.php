<?php

declare(strict_types=1);

namespace TaskFlow\Infrastructure\Persistence\Repositories;

use InvalidArgumentException;
use PDO;
use Throwable;
use TaskFlow\Domain\Repositories\ScheduleItemDispatchRepositoryInterface;

final class PdoScheduleItemDispatchRepository implements ScheduleItemDispatchRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function createForSchedule(int $scheduleId, array $items): array
    {
        if (!$this->scheduleExists($scheduleId)) {
            throw new InvalidArgumentException('Schedule not found');
        }

        $created = [];

        $this->pdo->beginTransaction();

        try {
            foreach ($items as $item) {
                $employeeId = (int) $item['employee_id'];
                $taskId = (int) $item['task_id'];

                $employee = $this->findEmployee($employeeId);
                if ($employee === null) {
                    throw new InvalidArgumentException(sprintf('Employee %d not found or inactive', $employeeId));
                }

                if (($employee['telegram_chat_id'] ?? null) === null || trim((string) $employee['telegram_chat_id']) === '') {
                    throw new InvalidArgumentException(sprintf('Employee %d does not have telegram_chat_id', $employeeId));
                }

                $task = $this->findTask($taskId);
                if ($task === null) {
                    throw new InvalidArgumentException(sprintf('Task %d not found or inactive', $taskId));
                }

                $scheduleItem = $this->insertScheduleItem($scheduleId, $employeeId, $taskId, $item);
                $this->insertDispatch((int) $scheduleItem['id'], $employeeId, (string) $employee['telegram_chat_id'], $task, $item);

                $created[] = $scheduleItem;
            }

            $this->pdo->commit();

            return $created;
        } catch (Throwable $e) {
            $this->pdo->rollBack();
            throw $e;
        }
    }

    private function scheduleExists(int $scheduleId): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM schedules WHERE id = :id');
        $stmt->execute([':id' => $scheduleId]);

        return (bool) $stmt->fetchColumn();
    }

    /** @return array<string, mixed>|null */
    private function findEmployee(int $employeeId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, name, telegram_chat_id FROM employees WHERE id = :id AND active = true');
        $stmt->execute([':id' => $employeeId]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /** @return array<string, mixed>|null */
    private function findTask(int $taskId): ?array
    {
        $stmt = $this->pdo->prepare('SELECT id, title FROM tasks WHERE id = :id AND active = true');
        $stmt->execute([':id' => $taskId]);
        $row = $stmt->fetch();

        return $row === false ? null : $row;
    }

    /** @param array<string, mixed> $item */
    /** @return array<string, mixed> */
    private function insertScheduleItem(int $scheduleId, int $employeeId, int $taskId, array $item): array
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO schedule_items (schedule_id, employee_id, task_id, start_time, end_time, notes, status)
             VALUES (:schedule_id, :employee_id, :task_id, :start_time, :end_time, :notes, :status)
             RETURNING *'
        );

        $stmt->execute([
            ':schedule_id' => $scheduleId,
            ':employee_id' => $employeeId,
            ':task_id' => $taskId,
            ':start_time' => $item['start_time'] ?? null,
            ':end_time' => $item['end_time'] ?? null,
            ':notes' => $item['notes'] ?? null,
            ':status' => 'queued',
        ]);

        return (array) $stmt->fetch();
    }

    /** @param array<string, mixed> $task */
    /** @param array<string, mixed> $item */
    private function insertDispatch(int $scheduleItemId, int $employeeId, string $recipientId, array $task, array $item): void
    {
        $message = $this->buildMessage((string) $task['title'], $item);

        $stmt = $this->pdo->prepare(
            'INSERT INTO message_dispatches (schedule_item_id, employee_id, channel, recipient_id, message, status)
             VALUES (:schedule_item_id, :employee_id, :channel, :recipient_id, :message, :status)'
        );

        $stmt->execute([
            ':schedule_item_id' => $scheduleItemId,
            ':employee_id' => $employeeId,
            ':channel' => 'telegram',
            ':recipient_id' => $recipientId,
            ':message' => $message,
            ':status' => 'pending',
        ]);
    }

    /** @param array<string, mixed> $item */
    private function buildMessage(string $taskTitle, array $item): string
    {
        $start = isset($item['start_time']) && $item['start_time'] !== null ? (string) $item['start_time'] : '-';
        $end = isset($item['end_time']) && $item['end_time'] !== null ? (string) $item['end_time'] : '-';
        $notes = isset($item['notes']) && trim((string) $item['notes']) !== '' ? (string) $item['notes'] : 'Sem observacoes';

        return sprintf(
            "Nova tarefa: %s\nHorario: %s - %s\nObservacoes: %s",
            $taskTitle,
            $start,
            $end,
            $notes
        );
    }
}
