<?php

declare(strict_types=1);

namespace TaskFlow\Tests;

final class EmployeeCrudTest extends HttpTestCase
{
    public function testUpdateAndDeleteEmployee(): void
    {
        $created = $this->authenticatedRequest('POST', '/employees', [
            'name' => 'Lucas Operador',
            'department' => 'Almoxarifado',
        ]);
        $createdJson = json_decode((string) $created->getBody(), true);

        $updated = $this->authenticatedRequest('PATCH', '/employees/' . $createdJson['id'], [
            'name' => 'Lucas Lima',
            'department' => 'Logistica',
            'active' => true,
        ]);
        $updatedJson = json_decode((string) $updated->getBody(), true);

        $this->assertSame(200, $updated->getStatusCode());
        $this->assertSame('Lucas Lima', $updatedJson['name']);
        $this->assertSame('Logistica', $updatedJson['department']);

        $deleted = $this->authenticatedRequest('DELETE', '/employees/' . $createdJson['id']);
        $this->assertSame(204, $deleted->getStatusCode());

        $show = $this->authenticatedRequest('GET', '/employees/' . $createdJson['id']);
        $showJson = json_decode((string) $show->getBody(), true);

        $this->assertSame(200, $show->getStatusCode());
        $this->assertFalse($showJson['active']);
    }
}
