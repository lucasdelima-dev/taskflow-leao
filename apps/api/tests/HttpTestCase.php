<?php

declare(strict_types=1);

namespace TaskFlow\Tests;

use DI\ContainerBuilder;
use PHPUnit\Framework\TestCase;
use Psr\Http\Message\ResponseInterface;
use Slim\App;
use Slim\Psr7\Factory\ServerRequestFactory;
use TaskFlow\Domain\Repositories\EmployeeRepositoryInterface;
use TaskFlow\Domain\Repositories\ScheduleRepositoryInterface;
use TaskFlow\Domain\Repositories\ScheduleItemDispatchRepositoryInterface;
use TaskFlow\Domain\Repositories\TaskRepositoryInterface;
use TaskFlow\Domain\Repositories\UserRepositoryInterface;
use TaskFlow\Domain\Services\NotificationGatewayInterface;
use TaskFlow\Domain\Services\TokenServiceInterface;
use TaskFlow\Infrastructure\Auth\HmacTokenService;
use TaskFlow\Presentation\Http\AppBootstrap;
use TaskFlow\Tests\Fakes\FakeNotificationGateway;
use TaskFlow\Tests\Fakes\InMemoryEmployeeRepository;
use TaskFlow\Tests\Fakes\InMemoryScheduleRepository;
use TaskFlow\Tests\Fakes\InMemoryScheduleItemDispatchRepository;
use TaskFlow\Tests\Fakes\InMemoryTaskRepository;
use TaskFlow\Tests\Fakes\InMemoryUserRepository;
use Psr\Http\Message\ResponseFactoryInterface;
use Slim\Psr7\Factory\ResponseFactory;

abstract class HttpTestCase extends TestCase
{
    protected App $app;
    protected FakeNotificationGateway $notificationGateway;

    protected function setUp(): void
    {
        parent::setUp();

        $_ENV['TELEGRAM_WEBHOOK_SECRET'] = '';
        $_SERVER['TELEGRAM_WEBHOOK_SECRET'] = '';
        putenv('TELEGRAM_WEBHOOK_SECRET=');
        $_ENV['APP_KEY'] = 'test-app-key';
        $_SERVER['APP_KEY'] = 'test-app-key';
        putenv('APP_KEY=test-app-key');

        $employeeRepo = new InMemoryEmployeeRepository();
        $taskRepo = new InMemoryTaskRepository();
        $scheduleRepo = new InMemoryScheduleRepository();
        $scheduleItemDispatchRepo = new InMemoryScheduleItemDispatchRepository();
        $userRepo = new InMemoryUserRepository();
        $this->notificationGateway = new FakeNotificationGateway();

        $builder = new ContainerBuilder();
        $builder->addDefinitions([
            EmployeeRepositoryInterface::class => fn (): EmployeeRepositoryInterface => $employeeRepo,
            TaskRepositoryInterface::class => fn (): TaskRepositoryInterface => $taskRepo,
            ScheduleRepositoryInterface::class => fn (): ScheduleRepositoryInterface => $scheduleRepo,
            ScheduleItemDispatchRepositoryInterface::class => fn (): ScheduleItemDispatchRepositoryInterface => $scheduleItemDispatchRepo,
            UserRepositoryInterface::class => fn (): UserRepositoryInterface => $userRepo,
            NotificationGatewayInterface::class => fn (): NotificationGatewayInterface => $this->notificationGateway,
            TokenServiceInterface::class => fn (): TokenServiceInterface => new HmacTokenService(),
            ResponseFactoryInterface::class => fn (): ResponseFactoryInterface => new ResponseFactory(),
        ]);

        $container = $builder->build();
        $this->app = AppBootstrap::create($container);
    }

    /** @param array<string, string> $headers */
    protected function request(string $method, string $uri, ?array $body = null, array $headers = []): ResponseInterface
    {
        $request = (new ServerRequestFactory())->createServerRequest($method, $uri);

        if ($body !== null) {
            $request = $request->withParsedBody($body)
                ->withHeader('Content-Type', 'application/json');
        }

        foreach ($headers as $name => $value) {
            $request = $request->withHeader($name, $value);
        }

        return $this->app->handle($request);
    }

    protected function authenticatedRequest(string $method, string $uri, ?array $body = null): ResponseInterface
    {
        return $this->request($method, $uri, $body, [
            'Authorization' => 'Bearer ' . $this->accessToken(),
        ]);
    }

    protected function accessToken(): string
    {
        $response = $this->request('POST', '/auth/login', [
            'email' => 'admin@taskflow.test',
            'password' => 'admin12345',
        ]);

        $payload = json_decode((string) $response->getBody(), true);

        return (string) $payload['access_token'];
    }
}
