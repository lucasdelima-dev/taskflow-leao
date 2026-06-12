<?php

declare(strict_types=1);

namespace TaskFlow\Domain\Services;

interface StorageGatewayInterface
{
    public function upload(string $path, string $contents, string $contentType = 'application/octet-stream'): string;
}
