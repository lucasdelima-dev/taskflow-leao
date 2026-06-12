<?php

declare(strict_types=1);

namespace TaskFlow\Tests;

final class TaskCreationTest extends HttpTestCase
{
    public function testCreateTask(): void
    {
        $response = $this->authenticatedRequest('POST', '/tasks', [
            'title' => 'Conferir estoque',
            'priority' => 'high',
        ]);

        $this->assertSame(201, $response->getStatusCode());

        $json = json_decode((string) $response->getBody(), true);

        $this->assertSame('Conferir estoque', $json['title']);
        $this->assertSame('high', $json['priority']);
    }
}
