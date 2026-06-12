<?php

declare(strict_types=1);

namespace TaskFlow\Presentation\Http\Middleware;

use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;
use TaskFlow\Domain\Repositories\UserRepositoryInterface;
use TaskFlow\Domain\Services\TokenServiceInterface;
use TaskFlow\Presentation\Http\Support\JsonResponder;

final class AuthMiddleware implements MiddlewareInterface
{
    public function __construct(
        private readonly TokenServiceInterface $tokens,
        private readonly UserRepositoryInterface $users,
        private readonly ResponseFactoryInterface $responseFactory,
        private readonly JsonResponder $responder,
    ) {
    }

    public function process(Request $request, RequestHandlerInterface $handler): Response
    {
        $header = $request->getHeaderLine('Authorization');
        if (!str_starts_with($header, 'Bearer ')) {
            return $this->unauthorized('Missing bearer token');
        }

        $claims = $this->tokens->verify(substr($header, 7));
        if ($claims === null) {
            return $this->unauthorized('Invalid or expired token');
        }

        $user = $this->users->findById((int) ($claims['sub'] ?? 0));
        if ($user === null) {
            return $this->unauthorized('User not found');
        }

        return $handler->handle($request->withAttribute('auth_user', [
            'id' => (int) $user['id'],
            'name' => (string) $user['name'],
            'email' => (string) $user['email'],
            'role' => (string) $user['role'],
        ]));
    }

    private function unauthorized(string $message): Response
    {
        return $this->responder->error($this->responseFactory->createResponse(), $message, 401);
    }
}
