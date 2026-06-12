<?php

declare(strict_types=1);

namespace TaskFlow\Presentation\Http\Support;

use JsonException;
use Psr\Http\Message\ResponseInterface as Response;

final class JsonResponder
{
    /** @param array<mixed> $payload */
    public function json(Response $response, array $payload, int $status = 200): Response
    {
        $response = $response->withStatus($status)
            ->withHeader('Content-Type', 'application/json');

        $response->getBody()->write($this->encode($payload));

        return $response;
    }

    public function error(Response $response, string $message, int $status): Response
    {
        return $this->json($response, ['error' => $message], $status);
    }

    public function noContent(Response $response): Response
    {
        return $response->withStatus(204);
    }

    /** @param array<mixed> $payload */
    private function encode(array $payload): string
    {
        try {
            return json_encode($payload, JSON_THROW_ON_ERROR);
        } catch (JsonException) {
            return '{"error":"Unable to encode response"}';
        }
    }
}
