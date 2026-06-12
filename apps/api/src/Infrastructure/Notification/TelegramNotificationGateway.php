<?php

declare(strict_types=1);

namespace TaskFlow\Infrastructure\Notification;

use TaskFlow\Domain\Services\NotificationGatewayInterface;
use TaskFlow\Domain\Services\NotificationResult;
use TaskFlow\Infrastructure\Support\Env;

final class TelegramNotificationGateway implements NotificationGatewayInterface
{
    public function sendMessage(string $channel, string $recipientId, string $message): NotificationResult
    {
        if ($channel !== 'telegram') {
            return new NotificationResult(false, null, 'Unsupported channel: ' . $channel);
        }

        $token = Env::get('TELEGRAM_BOT_TOKEN');
        if ($token === null) {
            return new NotificationResult(false, null, 'TELEGRAM_BOT_TOKEN is not configured');
        }

        $url = sprintf('https://api.telegram.org/bot%s/sendMessage', $token);
        $payload = json_encode([
            'chat_id' => $recipientId,
            'text' => $message,
        ], JSON_THROW_ON_ERROR);

        $context = stream_context_create([
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\n",
                'content' => $payload,
                'timeout' => 10,
            ],
        ]);

        $result = @file_get_contents($url, false, $context);
        if ($result === false) {
            return new NotificationResult(false, null, 'Telegram request failed');
        }

        /** @var array<string, mixed> $json */
        $json = json_decode($result, true) ?? [];
        $ok = (bool) ($json['ok'] ?? false);

        if (!$ok) {
            return new NotificationResult(false, null, (string) ($json['description'] ?? 'Unknown Telegram error'));
        }

        $externalId = isset($json['result']['message_id']) ? (string) $json['result']['message_id'] : null;

        return new NotificationResult(true, $externalId);
    }
}
