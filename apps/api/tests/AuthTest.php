<?php

declare(strict_types=1);

namespace TaskFlow\Tests;

final class AuthTest extends HttpTestCase
{
    public function testLoginReturnsBearerToken(): void
    {
        $response = $this->request('POST', '/auth/login', [
            'email' => 'admin@taskflow.test',
            'password' => 'admin12345',
        ]);

        $this->assertSame(200, $response->getStatusCode());

        $json = json_decode((string) $response->getBody(), true);

        $this->assertSame('Bearer', $json['token_type']);
        $this->assertNotEmpty($json['access_token']);
        $this->assertSame('admin@taskflow.test', $json['user']['email']);
    }

    public function testMeRequiresAuthenticatedUser(): void
    {
        $unauthorized = $this->request('GET', '/auth/me');
        $this->assertSame(401, $unauthorized->getStatusCode());

        $authorized = $this->authenticatedRequest('GET', '/auth/me');
        $this->assertSame(200, $authorized->getStatusCode());

        $json = json_decode((string) $authorized->getBody(), true);
        $this->assertSame('admin@taskflow.test', $json['user']['email']);
    }
}
