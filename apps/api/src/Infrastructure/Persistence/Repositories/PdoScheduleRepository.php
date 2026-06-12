<?php

declare(strict_types=1);

namespace TaskFlow\Infrastructure\Persistence\Repositories;

use PDO;
use TaskFlow\Domain\Repositories\ScheduleRepositoryInterface;

final class PdoScheduleRepository implements ScheduleRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM schedules ORDER BY schedule_date DESC, id DESC');

        return $stmt->fetchAll();
    }

    public function findWithItems(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM schedules WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $schedule = $stmt->fetch();

        if ($schedule === false) {
            return null;
        }

        $itemsStmt = $this->pdo->prepare(
            'SELECT
                si.*,
                e.name AS employee_name,
                e.department AS employee_department,
                e.telegram_chat_id AS employee_telegram_chat_id,
                t.title AS task_title,
                t.category AS task_category,
                t.priority AS task_priority,
                md.status AS dispatch_status,
                md.external_message_id,
                md.error_message,
                md.sent_at AS dispatch_sent_at
             FROM schedule_items si
             INNER JOIN employees e ON e.id = si.employee_id
             INNER JOIN tasks t ON t.id = si.task_id
             LEFT JOIN message_dispatches md ON md.schedule_item_id = si.id
             WHERE si.schedule_id = :schedule_id
             ORDER BY si.start_time NULLS LAST, si.id'
        );
        $itemsStmt->execute([':schedule_id' => $id]);

        $schedule = (array) $schedule;
        $schedule['items'] = $itemsStmt->fetchAll();

        return $schedule;
    }

    public function create(array $data): array
    {
        $sql = 'INSERT INTO schedules (schedule_date, status, created_by, sent_at)
                VALUES (:schedule_date, :status, :created_by, :sent_at)
                RETURNING *';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':schedule_date' => $data['schedule_date'],
            ':status' => $data['status'],
            ':created_by' => $data['created_by'],
            ':sent_at' => $data['sent_at'],
        ]);

        return (array) $stmt->fetch();
    }
}
