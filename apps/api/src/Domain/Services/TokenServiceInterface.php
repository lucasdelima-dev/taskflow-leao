<?php

declare(strict_types=1);

namespace TaskFlow\Domain\Services;

interface TokenServiceInterface
{
    /** @param array<string, mixed> $claims */
    public function issue(array $claims, int $ttlSeconds): string;

    /** @return array<string, mixed>|null */
    public function verify(string $token): ?array;
}
