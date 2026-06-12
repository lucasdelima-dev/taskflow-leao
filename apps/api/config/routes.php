<?php

declare(strict_types=1);

use Slim\App;
use Slim\Routing\RouteCollectorProxy;
use TaskFlow\Presentation\Http\Controllers\AuthController;
use TaskFlow\Presentation\Http\Controllers\EmployeeController;
use TaskFlow\Presentation\Http\Controllers\HealthController;
use TaskFlow\Presentation\Http\Controllers\ScheduleController;
use TaskFlow\Presentation\Http\Controllers\TaskController;
use TaskFlow\Presentation\Http\Controllers\TelegramWebhookController;
use TaskFlow\Presentation\Http\Middleware\AuthMiddleware;
use TaskFlow\Presentation\Http\Support\JsonResponder;

return static function (App $app): void {
    $app->get('/', static function ($request, $response) use ($app) {
        return $app->getContainer()->get(JsonResponder::class)->json($response, [
            'name' => 'TaskFlow Operacional API',
            'status' => 'ok',
        ]);
    });

    $app->get('/health', HealthController::class);
    $app->post('/auth/login', [AuthController::class, 'login']);
    $app->post('/telegram/webhook', TelegramWebhookController::class);

    $app->group('', static function (RouteCollectorProxy $group): void {
        $group->get('/auth/me', [AuthController::class, 'me']);

        $group->get('/employees', [EmployeeController::class, 'list']);
        $group->get('/employees/{id}', [EmployeeController::class, 'show']);
        $group->post('/employees', [EmployeeController::class, 'create']);
        $group->patch('/employees/{id}', [EmployeeController::class, 'update']);
        $group->delete('/employees/{id}', [EmployeeController::class, 'delete']);

        $group->get('/tasks', [TaskController::class, 'list']);
        $group->get('/tasks/{id}', [TaskController::class, 'show']);
        $group->post('/tasks', [TaskController::class, 'create']);
        $group->patch('/tasks/{id}', [TaskController::class, 'update']);
        $group->delete('/tasks/{id}', [TaskController::class, 'delete']);

        $group->get('/schedules', [ScheduleController::class, 'list']);
        $group->get('/schedules/{id}', [ScheduleController::class, 'show']);
        $group->post('/schedules', [ScheduleController::class, 'create']);
        $group->post('/schedules/{id}/items', [ScheduleController::class, 'createItems']);
    })->add(AuthMiddleware::class);
};
