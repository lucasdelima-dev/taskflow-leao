<?php

declare(strict_types=1);

namespace TaskFlow\Tests;

final class TaskCrudTest extends HttpTestCase
{
    public function testUpdateAndDeleteTask(): void
    {
        $created = $this->authenticatedRequest('POST', '/tasks', [
            'title' => 'Conferir estoque',
            'priority' => 'normal',
        ]);
        $createdJson = json_decode((string) $created->getBody(), true);

        $updated = $this->authenticatedRequest('PATCH', '/tasks/' . $createdJson['id'], [
            'title' => 'Conferir estoque seco',
            'priority' => 'high',
            'estimated_minutes' => 45,
        ]);
        $updatedJson = json_decode((string) $updated->getBody(), true);

        $this->assertSame(200, $updated->getStatusCode());
        $this->assertSame('Conferir estoque seco', $updatedJson['title']);
        $this->assertSame('high', $updatedJson['priority']);

        $deleted = $this->authenticatedRequest('DELETE', '/tasks/' . $createdJson['id']);
        $this->assertSame(204, $deleted->getStatusCode());

        $show = $this->authenticatedRequest('GET', '/tasks/' . $createdJson['id']);
        $showJson = json_decode((string) $show->getBody(), true);

        $this->assertSame(200, $show->getStatusCode());
        $this->assertFalse($showJson['active']);
    }
}
