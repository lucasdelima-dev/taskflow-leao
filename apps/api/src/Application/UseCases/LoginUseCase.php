<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use InvalidArgumentException;
use TaskFlow\Domain\Repositories\UserRepositoryInterface;
use TaskFlow\Domain\Services\TokenServiceInterface;

final class LoginUseCase
{
    public function __construct(
        private readonly UserRepositoryInterface $users,
        private readonly TokenServiceInterface $tokens,
    ) {
    }

    /** @param array<string, mixed> $input */
    /** @return array<string, mixed> */
    public function execute(array $input): array
    {
        $email = strtolower(trim((string) ($input['email'] ?? '')));
        $password = (string) ($input['password'] ?? '');

        if ($email === '' || $password === '') {
            throw new InvalidArgumentException('Email and password are required');
        }

        $user = $this->users->findByEmail($email);
        if ($user === null || !password_verify($password, (string) $user['password_hash'])) {
            throw new InvalidArgumentException('Invalid credentials');
        }

        $safeUser = [
            'id' => (int) $user['id'],
            'name' => (string) $user['name'],
            'email' => (string) $user['email'],
            'role' => (string) $user['role'],
        ];

        return [
            'access_token' => $this->tokens->issue([
                'sub' => $safeUser['id'],
                'email' => $safeUser['email'],
                'role' => $safeUser['role'],
            ], 60 * 60 * 8),
            'token_type' => 'Bearer',
            'expires_in' => 60 * 60 * 8,
            'user' => $safeUser,
        ];
    }
}
