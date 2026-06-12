<?php

declare(strict_types=1);

namespace TaskFlow\Presentation\Http;

use DI\Bridge\Slim\Bridge;
use DI\ContainerBuilder;
use Dotenv\Dotenv;
use Psr\Container\ContainerInterface;
use Slim\App;
use TaskFlow\Infrastructure\Support\Env;

final class AppBootstrap
{
    public static function create(?ContainerInterface $container = null): App
    {
        self::loadEnv();

        $resolvedContainer = $container ?? self::buildContainer();

        $app = Bridge::create($resolvedContainer);
        $app->addBodyParsingMiddleware();
        $app->addRoutingMiddleware();

        $debug = Env::bool('APP_DEBUG', false);
        $app->addErrorMiddleware($debug, true, true);

        (require __DIR__ . '/../../../config/routes.php')($app);

        return $app;
    }

    private static function buildContainer(): ContainerInterface
    {
        $builder = new ContainerBuilder();
        $builder->addDefinitions(require __DIR__ . '/../../../config/container.php');

        return $builder->build();
    }

    private static function loadEnv(): void
    {
        $apiDir = dirname(__DIR__, 3);
        $rootDir = dirname(__DIR__, 5);

        if (file_exists($apiDir . '/.env')) {
            Dotenv::createImmutable($apiDir)->safeLoad();
        }

        if (file_exists($rootDir . '/.env')) {
            Dotenv::createImmutable($rootDir)->safeLoad();
        }
    }
}
