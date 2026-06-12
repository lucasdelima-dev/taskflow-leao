<?php

declare(strict_types=1);

namespace TaskFlow\Domain\Services;

final class NotificationResult
{
    public function __construct(
        public readonly bool $success,
        public readonly ?string $externalMessageId = null,
        public readonly ?string $errorMessage = null,
    ) {
    }
}
