<?php

declare(strict_types=1);

namespace TaskFlow\Presentation\Http\Controllers;

use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use TaskFlow\Application\UseCases\LoginUseCase;
use TaskFlow\Presentation\Http\Support\JsonResponder;

final class AuthController
{
    public function __construct(
        private readonly LoginUseCase $login,
        private readonly JsonResponder $responder,
    ) {
    }

    public function login(Request $request, Response $response): Response
    {
        try {
            $payload = (array) ($request->getParsedBody() ?? []);
            $result = $this->login->execute($payload);

            return $this->responder->json($response, $result);
        } catch (InvalidArgumentException $e) {
            return $this->responder->error($response, $e->getMessage(), 401);
        }
    }

    public function me(Request $request, Response $response): Response
    {
        return $this->responder->json($response, [
            'user' => $request->getAttribute('auth_user'),
        ]);
    }
}
