<?php

declare(strict_types=1);

namespace TaskFlow\Infrastructure\Storage;

use Aws\S3\S3Client;
use TaskFlow\Domain\Services\StorageGatewayInterface;
use TaskFlow\Infrastructure\Support\Env;

final class CloudflareR2StorageGateway implements StorageGatewayInterface
{
    private S3Client $client;
    private string $bucket;

    public function __construct()
    {
        $this->bucket = (string) Env::get('R2_BUCKET', '');

        $this->client = new S3Client([
            'version' => 'latest',
            'region' => 'auto',
            'endpoint' => Env::get('R2_ENDPOINT'),
            'credentials' => [
                'key' => Env::get('R2_ACCESS_KEY_ID'),
                'secret' => Env::get('R2_SECRET_ACCESS_KEY'),
            ],
            'use_path_style_endpoint' => true,
        ]);
    }

    public function upload(string $path, string $contents, string $contentType = 'application/octet-stream'): string
    {
        $this->client->putObject([
            'Bucket' => $this->bucket,
            'Key' => $path,
            'Body' => $contents,
            'ContentType' => $contentType,
        ]);

        return $path;
    }
}
