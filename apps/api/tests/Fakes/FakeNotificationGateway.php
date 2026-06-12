<?php

declare(strict_types=1);

namespace TaskFlow\Tests\Fakes;

use TaskFlow\Domain\Services\NotificationGatewayInterface;
use TaskFlow\Domain\Services\NotificationResult;

final class FakeNotificationGateway implements NotificationGatewayInterface
{
    /** @var array<int, array<string, string>> */
    public array $sent = [];

    public function sendMessage(string $channel, string $recipientId, string $message): NotificationResult
    {
        $this->sent[] = [
            'channel' => $channel,
            'recipient_id' => $recipientId,
            'message' => $message,
        ];

        return new NotificationResult(true, 'fake-message-id');
    }
}
