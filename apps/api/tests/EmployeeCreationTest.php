<?php

declare(strict_types=1);

namespace TaskFlow\Tests;

final class EmployeeCreationTest extends HttpTestCase
{
    public function testCreateEmployee(): void
    {
        $response = $this->authenticatedRequest('POST', '/employees', [
            'name' => 'Maria Operadora',
            'department' => 'Logistica',
        ]);

        $this->assertSame(201, $response->getStatusCode());

        $json = json_decode((string) $response->getBody(), true);

        $this->assertSame('Maria Operadora', $json['name']);
        $this->assertSame('Logistica', $json['department']);
    }
}
