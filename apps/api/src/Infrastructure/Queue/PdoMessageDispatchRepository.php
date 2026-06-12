<?php

declare(strict_types=1);

namespace TaskFlow\Infrastructure\Queue;

use DateTimeImmutable;
use PDO;
use TaskFlow\Domain\Repositories\MessageDispatchRepositoryInterface;

final class PdoMessageDispatchRepository implements MessageDispatchRepositoryInterface
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function findPending(int $limit = 50): array
    {
        $stmt = $this->pdo->prepare(
            'SELECT * FROM message_dispatches
             WHERE status = :status
             ORDER BY id ASC
             LIMIT :limit'
        );
        $stmt->bindValue(':status', 'pending');
        $stmt->bindValue(':limit', $limit, PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function markSent(int $id, ?string $externalMessageId = null): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE message_dispatches
             SET status = :status,
                 external_message_id = :external_message_id,
                 sent_at = :sent_at,
                 updated_at = :updated_at
             WHERE id = :id'
        );

        $now = (new DateTimeImmutable())->format('Y-m-d H:i:s');

        $stmt->execute([
            ':status' => 'sent',
            ':external_message_id' => $externalMessageId,
            ':sent_at' => $now,
            ':updated_at' => $now,
            ':id' => $id,
        ]);
    }

    public function markFailed(int $id, string $errorMessage): void
    {
        $stmt = $this->pdo->prepare(
            'UPDATE message_dispatches
             SET status = :status,
                 error_message = :error_message,
                 updated_at = :updated_at
             WHERE id = :id'
        );

        $stmt->execute([
            ':status' => 'failed',
            ':error_message' => $errorMessage,
            ':updated_at' => (new DateTimeImmutable())->format('Y-m-d H:i:s'),
            ':id' => $id,
        ]);
    }
}
