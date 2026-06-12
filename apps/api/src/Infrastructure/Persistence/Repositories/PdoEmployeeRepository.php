<?php

declare(strict_types=1);

namespace TaskFlow\Infrastructure\Persistence\Repositories;

use PDO;
use TaskFlow\Domain\Repositories\EmployeeRepositoryInterface;

final class PdoEmployeeRepository implements EmployeeRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function all(): array
    {
        $stmt = $this->pdo->query('SELECT * FROM employees ORDER BY id DESC');

        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare('SELECT * FROM employees WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row === false ? null : (array) $row;
    }

    public function create(array $data): array
    {
        $sql = 'INSERT INTO employees (name, telegram_chat_id, telegram_link_code, phone, role, department, active)
                VALUES (:name, :telegram_chat_id, :telegram_link_code, :phone, :role, :department, :active)
                RETURNING *';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':name' => $data['name'],
            ':telegram_chat_id' => $data['telegram_chat_id'],
            ':telegram_link_code' => $data['telegram_link_code'],
            ':phone' => $data['phone'],
            ':role' => $data['role'],
            ':department' => $data['department'],
            ':active' => $data['active'],
        ]);

        return (array) $stmt->fetch();
    }

    public function update(int $id, array $data): ?array
    {
        $sql = 'UPDATE employees
                SET name = :name,
                    telegram_chat_id = :telegram_chat_id,
                    telegram_link_code = :telegram_link_code,
                    phone = :phone,
                    role = :role,
                    department = :department,
                    active = :active,
                    updated_at = NOW()
                WHERE id = :id
                RETURNING *';

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            ':id' => $id,
            ':name' => $data['name'],
            ':telegram_chat_id' => $data['telegram_chat_id'],
            ':telegram_link_code' => $data['telegram_link_code'],
            ':phone' => $data['phone'],
            ':role' => $data['role'],
            ':department' => $data['department'],
            ':active' => $data['active'],
        ]);

        $row = $stmt->fetch();

        return $row === false ? null : (array) $row;
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE employees
             SET active = false,
                 updated_at = NOW()
             WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);

        return $stmt->rowCount() > 0;
    }

    public function findActiveByTelegramLinkCode(string $linkCode): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM employees
             WHERE telegram_link_code = :telegram_link_code
               AND active = true
             LIMIT 1'
        );
        $stmt->execute([':telegram_link_code' => $linkCode]);

        $row = $stmt->fetch();

        return $row === false ? null : (array) $row;
    }

    public function attachTelegramChatId(int $employeeId, string $chatId): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE employees
             SET telegram_chat_id = :telegram_chat_id,
                 updated_at = NOW()
             WHERE id = :id'
        );

        $stmt->execute([
            ':telegram_chat_id' => $chatId,
            ':id' => $employeeId,
        ]);
    }
}
