<?php

declare(strict_types=1);

namespace TaskFlow\Tests;

final class TelegramWebhookLinkTest extends HttpTestCase
{
    public function testWebhookStartLinksEmployeeByCode(): void
    {
        $createResponse = $this->authenticatedRequest('POST', '/employees', [
            'name' => 'Joao Operador',
            'telegram_link_code' => 'JOA123',
        ]);

        $this->assertSame(201, $createResponse->getStatusCode());

        $webhookResponse = $this->request('POST', '/telegram/webhook', [
            'message' => [
                'text' => '/start JOA123',
                'chat' => [
                    'id' => 123456789,
                ],
            ],
        ]);

        $this->assertSame(200, $webhookResponse->getStatusCode());

        $webhookJson = json_decode((string) $webhookResponse->getBody(), true);
        $this->assertSame('linked', $webhookJson['status']);
        $this->assertSame('123456789', $webhookJson['telegram_chat_id']);
        $this->assertTrue($webhookJson['notification_sent']);
        $this->assertCount(1, $this->notificationGateway->sent);
        $this->assertSame('telegram', $this->notificationGateway->sent[0]['channel']);
        $this->assertSame('123456789', $this->notificationGateway->sent[0]['recipient_id']);

        $employeesResponse = $this->authenticatedRequest('GET', '/employees');
        $employeesJson = json_decode((string) $employeesResponse->getBody(), true);

        $this->assertSame('123456789', $employeesJson[0]['telegram_chat_id']);
        $this->assertSame('JOA123', $employeesJson[0]['telegram_link_code']);
    }

    public function testWebhookStartWithInvalidCodeSendsGuidanceMessage(): void
    {
        $webhookResponse = $this->request('POST', '/telegram/webhook', [
            'message' => [
                'text' => '/start CODIGOERRADO',
                'chat' => [
                    'id' => 999888777,
                ],
            ],
        ]);

        $this->assertSame(200, $webhookResponse->getStatusCode());

        $webhookJson = json_decode((string) $webhookResponse->getBody(), true);
        $this->assertSame('rejected', $webhookJson['status']);
        $this->assertTrue($webhookJson['notification_sent']);
        $this->assertCount(1, $this->notificationGateway->sent);
        $this->assertSame('999888777', $this->notificationGateway->sent[0]['recipient_id']);
    }
}
