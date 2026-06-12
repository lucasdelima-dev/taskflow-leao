<?php

declare(strict_types=1);

namespace TaskFlow\Presentation\Http\Controllers;

use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use TaskFlow\Application\UseCases\LinkEmployeeTelegramUseCase;
use TaskFlow\Domain\Services\NotificationGatewayInterface;
use TaskFlow\Infrastructure\Support\Env;
use TaskFlow\Presentation\Http\Support\JsonResponder;

final class TelegramWebhookController
{
    public function __construct(
        private readonly LinkEmployeeTelegramUseCase $linkEmployeeTelegram,
        private readonly NotificationGatewayInterface $notificationGateway,
        private readonly JsonResponder $responder,
    ) {
    }

    public function __invoke(Request $request, Response $response): Response
    {
        $expectedSecret = Env::get('TELEGRAM_WEBHOOK_SECRET');
        $receivedSecret = $request->getHeaderLine('X-Telegram-Bot-Api-Secret-Token');

        if ($expectedSecret !== null && $expectedSecret !== '' && $receivedSecret !== $expectedSecret) {
            return $this->responder->error($response, 'Invalid webhook secret', 401);
        }

        $payload = (array) ($request->getParsedBody() ?? []);
        if ($payload === []) {
            $rawBody = (string) $request->getBody();
            if ($rawBody !== '') {
                $decoded = json_decode($rawBody, true);
                if (is_array($decoded)) {
                    $payload = $decoded;
                }
            }
        }

        $message = $payload['message'] ?? $payload['edited_message'] ?? null;
        $text = is_array($message) ? (string) ($message['text'] ?? '') : '';
        $chatId = is_array($message) ? (string) ($message['chat']['id'] ?? '') : '';

        if ($text !== '' && preg_match('/^\\/start(?:@[\\w_]+)?(?:\\s+(.+))?$/i', $text, $matches) === 1) {
            $linkCode = trim((string) ($matches[1] ?? ''));

            if ($linkCode === '') {
                $this->sendTelegramReply(
                    $chatId,
                    'Para vincular sua conta, use o formato: /start CODIGO_DE_VINCULO'
                );

                return $this->responder->json($response, [
                    'status' => 'received',
                    'message' => 'start command received without link code',
                ]);
            }

            try {
                $employee = $this->linkEmployeeTelegram->execute($linkCode, $chatId);
                $result = $this->sendTelegramReply(
                    $chatId,
                    sprintf(
                        'Vinculo confirmado para %s. Voce ja pode receber tarefas por aqui.',
                        (string) ($employee['name'] ?? 'funcionario')
                    )
                );

                return $this->responder->json($response, [
                    'status' => 'linked',
                    'employee_id' => $employee['id'] ?? null,
                    'employee_name' => $employee['name'] ?? null,
                    'telegram_chat_id' => $chatId,
                    'notification_sent' => $result,
                ]);
            } catch (InvalidArgumentException $e) {
                $result = $this->sendTelegramReply(
                    $chatId,
                    'Codigo de vinculo invalido. Solicite um novo codigo ao gestor.'
                );

                return $this->responder->json($response, [
                    'status' => 'rejected',
                    'error' => $e->getMessage(),
                    'notification_sent' => $result,
                ]);
            }
        }

        return $this->responder->json($response, [
            'status' => 'received',
            'received_at' => date('c'),
            'payload_keys' => array_keys($payload),
        ]);
    }

    private function sendTelegramReply(string $chatId, string $message): bool
    {
        if ($chatId === '') {
            return false;
        }

        $result = $this->notificationGateway->sendMessage('telegram', $chatId, $message);

        return $result->success;
    }
}
