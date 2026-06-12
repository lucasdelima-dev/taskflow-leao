<?php

declare(strict_types=1);

namespace TaskFlow\Presentation\Http\Controllers;

use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use TaskFlow\Application\UseCases\CreateScheduleUseCase;
use TaskFlow\Application\UseCases\CreateScheduleItemsUseCase;
use TaskFlow\Application\UseCases\GetScheduleUseCase;
use TaskFlow\Application\UseCases\ListSchedulesUseCase;
use TaskFlow\Presentation\Http\Support\JsonResponder;

final class ScheduleController
{
    public function __construct(
        private readonly ListSchedulesUseCase $listSchedules,
        private readonly GetScheduleUseCase $getSchedule,
        private readonly CreateScheduleUseCase $createSchedule,
        private readonly CreateScheduleItemsUseCase $createScheduleItems,
        private readonly JsonResponder $responder,
    ) {
    }

    public function list(Request $request, Response $response): Response
    {
        return $this->responder->json($response, $this->listSchedules->execute());
    }

    public function show(Request $request, Response $response): Response
    {
        $schedule = $this->getSchedule->execute((int) $request->getAttribute('id', 0));
        if ($schedule === null) {
            return $this->responder->error($response, 'Schedule not found', 404);
        }

        return $this->responder->json($response, $schedule);
    }

    public function create(Request $request, Response $response): Response
    {
        try {
            $payload = (array) ($request->getParsedBody() ?? []);
            $schedule = $this->createSchedule->execute($payload);

            return $this->responder->json($response, $schedule, 201);
        } catch (InvalidArgumentException $e) {
            return $this->responder->error($response, $e->getMessage(), 422);
        }
    }

    public function createItems(Request $request, Response $response): Response
    {
        try {
            $scheduleId = (int) $request->getAttribute('id', 0);
            $payload = (array) ($request->getParsedBody() ?? []);
            $items = $this->createScheduleItems->execute($scheduleId, $payload);

            return $this->responder->json($response, $items, 201);
        } catch (InvalidArgumentException $e) {
            return $this->responder->error($response, $e->getMessage(), 422);
        }
    }
}
