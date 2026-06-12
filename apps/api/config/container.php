<?php

declare(strict_types=1);

use TaskFlow\Domain\Repositories\EmployeeRepositoryInterface;
use TaskFlow\Domain\Repositories\MessageDispatchRepositoryInterface;
use TaskFlow\Domain\Repositories\ScheduleRepositoryInterface;
use TaskFlow\Domain\Repositories\ScheduleItemDispatchRepositoryInterface;
use TaskFlow\Domain\Repositories\TaskRepositoryInterface;
use TaskFlow\Domain\Repositories\UserRepositoryInterface;
use TaskFlow\Domain\Services\NotificationGatewayInterface;
use TaskFlow\Domain\Services\StorageGatewayInterface;
use TaskFlow\Domain\Services\TokenServiceInterface;
use TaskFlow\Infrastructure\Auth\HmacTokenService;
use TaskFlow\Infrastructure\Notification\TelegramNotificationGateway;
use TaskFlow\Infrastructure\Persistence\PdoConnection;
use TaskFlow\Infrastructure\Persistence\Repositories\PdoEmployeeRepository;
use TaskFlow\Infrastructure\Persistence\Repositories\PdoScheduleRepository;
use TaskFlow\Infrastructure\Persistence\Repositories\PdoScheduleItemDispatchRepository;
use TaskFlow\Infrastructure\Persistence\Repositories\PdoTaskRepository;
use TaskFlow\Infrastructure\Persistence\Repositories\PdoUserRepository;
use TaskFlow\Infrastructure\Queue\PdoMessageDispatchRepository;
use TaskFlow\Infrastructure\Storage\CloudflareR2StorageGateway;
use Psr\Http\Message\ResponseFactoryInterface;
use Slim\Psr7\Factory\ResponseFactory;

return [
    \PDO::class => static fn (): \PDO => PdoConnection::createFromEnv(),

    EmployeeRepositoryInterface::class => static fn (\PDO $pdo): EmployeeRepositoryInterface => new PdoEmployeeRepository($pdo),
    TaskRepositoryInterface::class => static fn (\PDO $pdo): TaskRepositoryInterface => new PdoTaskRepository($pdo),
    ScheduleRepositoryInterface::class => static fn (\PDO $pdo): ScheduleRepositoryInterface => new PdoScheduleRepository($pdo),
    ScheduleItemDispatchRepositoryInterface::class => static fn (\PDO $pdo): ScheduleItemDispatchRepositoryInterface => new PdoScheduleItemDispatchRepository($pdo),
    MessageDispatchRepositoryInterface::class => static fn (\PDO $pdo): MessageDispatchRepositoryInterface => new PdoMessageDispatchRepository($pdo),
    UserRepositoryInterface::class => static fn (\PDO $pdo): UserRepositoryInterface => new PdoUserRepository($pdo),

    NotificationGatewayInterface::class => static fn (): NotificationGatewayInterface => new TelegramNotificationGateway(),
    StorageGatewayInterface::class => static fn (): StorageGatewayInterface => new CloudflareR2StorageGateway(),
    TokenServiceInterface::class => static fn (): TokenServiceInterface => new HmacTokenService(),
    ResponseFactoryInterface::class => static fn (): ResponseFactoryInterface => new ResponseFactory(),
];
