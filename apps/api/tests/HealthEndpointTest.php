<?php

declare(strict_types=1);

namespace TaskFlow\Tests;

final class HealthEndpointTest extends HttpTestCase
{
    public function testHealthEndpointReturnsOk(): void
    {
        $response = $this->request('GET', '/health');

        $this->assertSame(200, $response->getStatusCode());
        $this->assertSame('{"status":"ok"}', (string) $response->getBody());
    }
}
