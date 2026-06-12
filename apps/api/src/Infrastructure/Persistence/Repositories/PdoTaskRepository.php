<?php

declare(strict_types=1);

namespace TaskFlow\Infrastructure\Persistence\Repositories;

use PDO;
use TaskFlow\Domain\Repositories\TaskRepositoryInterface;

final class PdoTaskRepository implements TaskRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM tasks ORDER BY id DESC');

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : (array) $row;
    }

    public function create(array $data): array
    {
        $sql = 'INSERT INTO tasks (title, description, category, priority, estimated_minutes, active)
                VALUES (:title, :description, :category, :priority, :estimated_minutes, :active)
                RETURNING *';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':category' => $data['category'],
            ':priority' => $data['priority'],
            ':estimated_minutes' => $data['estimated_minutes'],
            ':active' => $data['active'],
        ]);

        return (array) $stmt->fetch();
    }

    public function update(int $id, array $data): ?array
    {
        $sql = 'UPDATE tasks
                SET title = :title,
                    description = :description,
                    category = :category,
                    priority = :priority,
                    estimated_minutes = :estimated_minutes,
                    active = :active,
                    updated_at = NOW()
                WHERE id = :id
                RETURNING *';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':category' => $data['category'],
            ':priority' => $data['priority'],
            ':estimated_minutes' => $data['estimated_minutes'],
            ':active' => $data['active'],
        ]);

        $row = $stmt->fetch();

        return $row === false ? null : (array) $row;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE tasks
             SET active = false,
                 updated_at = NOW()
             WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }
}
