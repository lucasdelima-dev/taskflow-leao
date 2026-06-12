<?php

declare(strict_types=1);

namespace TaskFlow\Presentation\Http\Controllers;

use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use TaskFlow\Presentation\Http\Support\JsonResponder;

final class HealthController
{
    public function __construct(private readonly JsonResponder $responder)
    {
    }

    public function __invoke(Request $request, Response $response): Response
    {
        return $this->responder->json($response, ['status' => 'ok']);
    }
}
