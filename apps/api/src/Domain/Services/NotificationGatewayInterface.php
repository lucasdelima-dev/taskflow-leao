<?php

declare(strict_types=1);

namespace TaskFlow\Domain\Services;

interface NotificationGatewayInterface
{
    public function sendMessage(string $channel, string $recipientId, string $message): NotificationResult;
}
