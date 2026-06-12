<?php

declare(strict_types=1);

namespace TaskFlow\Tests;

final class ScheduleDetailTest extends HttpTestCase
{
    public function testShowScheduleReturnsItemsCollection(): void
    {
        $created = $this->authenticatedRequest('POST', '/schedules', [
            'schedule_date' => '2026-06-05',
            'status' => 'draft',
        ]);
        $createdJson = json_decode((string) $created->getBody(), true);

        $show = $this->authenticatedRequest('GET', '/schedules/' . $createdJson['id']);
        $showJson = json_decode((string) $show->getBody(), true);

        $this->assertSame(200, $show->getStatusCode());
        $this->assertSame($createdJson['id'], $showJson['id']);
        $this->assertSame([], $showJson['items']);
    }
}
