<?php

declare(strict_types=1);

namespace TaskFlow\Presentation\Http\Controllers;

use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use TaskFlow\Application\UseCases\CreateTaskUseCase;
use TaskFlow\Application\UseCases\DeleteTaskUseCase;
use TaskFlow\Application\UseCases\GetTaskUseCase;
use TaskFlow\Application\UseCases\ListTasksUseCase;
use TaskFlow\Application\UseCases\UpdateTaskUseCase;
use TaskFlow\Presentation\Http\Support\JsonResponder;

final class TaskController
{
    public function __construct(
        private readonly ListTasksUseCase $listTasks,
        private readonly GetTaskUseCase $getTask,
        private readonly CreateTaskUseCase $createTask,
        private readonly UpdateTaskUseCase $updateTask,
        private readonly DeleteTaskUseCase $deleteTask,
        private readonly JsonResponder $responder,
    ) {
    }

    public function list(Request $request, Response $response): Response
    {
        return $this->responder->json($response, $this->listTasks->execute());
    }

    public function show(Request $request, Response $response): Response
    {
        $task = $this->getTask->execute((int) $request->getAttribute('id', 0));
        if ($task === null) {
            return $this->responder->error($response, 'Task not found', 404);
        }

        return $this->responder->json($response, $task);
    }

    public function create(Request $request, Response $response): Response
    {
        try {
            $payload = (array) ($request->getParsedBody() ?? []);
            $task = $this->createTask->execute($payload);

            return $this->responder->json($response, $task, 201);
        } catch (InvalidArgumentException $e) {
            return $this->responder->error($response, $e->getMessage(), 422);
        }
    }

    public function update(Request $request, Response $response): Response
    {
        try {
            $task = $this->updateTask->execute(
                (int) $request->getAttribute('id', 0),
                (array) ($request->getParsedBody() ?? []),
            );

            if ($task === null) {
                return $this->responder->error($response, 'Task not found', 404);
            }

            return $this->responder->json($response, $task);
        } catch (InvalidArgumentException $e) {
            return $this->responder->error($response, $e->getMessage(), 422);
        }
    }

    public function delete(Request $request, Response $response): Response
    {
        try {
            $deleted = $this->deleteTask->execute((int) $request->getAttribute('id', 0));
            if (!$deleted) {
                return $this->responder->error($response, 'Task not found', 404);
            }

            return $this->responder->noContent($response);
        } catch (InvalidArgumentException $e) {
            return $this->responder->error($response, $e->getMessage(), 422);
        }
    }
}
