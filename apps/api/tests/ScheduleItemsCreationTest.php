<?php

declare(strict_types=1);

namespace TaskFlow\Tests;

final class ScheduleItemsCreationTest extends HttpTestCase
{
    public function testCreateScheduleItemsAndQueueDispatches(): void
    {
        $response = $this->authenticatedRequest('POST', '/schedules/1/items', [
            'items' => [
                [
                    'employee_id' => 10,
                    'task_id' => 20,
                    'start_time' => '08:00',
                    'end_time' => '09:00',
                    'notes' => 'Prioridade alta',
                ],
            ],
        ]);

        $this->assertSame(201, $response->getStatusCode());

        $json = json_decode((string) $response->getBody(), true);

        $this->assertSame(1, count($json));
        $this->assertSame(1, $json[0]['schedule_id']);
        $this->assertSame(10, $json[0]['employee_id']);
        $this->assertSame('queued', $json[0]['status']);
    }
}
