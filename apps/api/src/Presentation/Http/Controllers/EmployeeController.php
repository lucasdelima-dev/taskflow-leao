<?php

declare(strict_types=1);

namespace TaskFlow\Presentation\Http\Controllers;

use InvalidArgumentException;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use TaskFlow\Application\UseCases\CreateEmployeeUseCase;
use TaskFlow\Application\UseCases\DeleteEmployeeUseCase;
use TaskFlow\Application\UseCases\GetEmployeeUseCase;
use TaskFlow\Application\UseCases\ListEmployeesUseCase;
use TaskFlow\Application\UseCases\UpdateEmployeeUseCase;
use TaskFlow\Presentation\Http\Support\JsonResponder;

final class EmployeeController
{
    public function __construct(
        private readonly ListEmployeesUseCase $listEmployees,
        private readonly GetEmployeeUseCase $getEmployee,
        private readonly CreateEmployeeUseCase $createEmployee,
        private readonly UpdateEmployeeUseCase $updateEmployee,
        private readonly DeleteEmployeeUseCase $deleteEmployee,
        private readonly JsonResponder $responder,
    ) {
    }

    public function list(Request $request, Response $response): Response
    {
        return $this->responder->json($response, $this->listEmployees->execute());
    }

    public function show(Request $request, Response $response): Response
    {
        $employee = $this->getEmployee->execute((int) $request->getAttribute('id', 0));
        if ($employee === null) {
            return $this->responder->error($response, 'Employee not found', 404);
        }

        return $this->responder->json($response, $employee);
    }

    public function create(Request $request, Response $response): Response
    {
        try {
            $payload = (array) ($request->getParsedBody() ?? []);
            $employee = $this->createEmployee->execute($payload);

            return $this->responder->json($response, $employee, 201);
        } catch (InvalidArgumentException $e) {
            return $this->responder->error($response, $e->getMessage(), 422);
        }
    }

    public function update(Request $request, Response $response): Response
    {
        try {
            $employee = $this->updateEmployee->execute(
                (int) $request->getAttribute('id', 0),
                (array) ($request->getParsedBody() ?? []),
            );

            if ($employee === null) {
                return $this->responder->error($response, 'Employee not found', 404);
            }

            return $this->responder->json($response, $employee);
        } catch (InvalidArgumentException $e) {
            return $this->responder->error($response, $e->getMessage(), 422);
        }
    }

    public function delete(Request $request, Response $response): Response
    {
        try {
            $deleted = $this->deleteEmployee->execute((int) $request->getAttribute('id', 0));
            if (!$deleted) {
                return $this->responder->error($response, 'Employee not found', 404);
            }

            return $this->responder->noContent($response);
        } catch (InvalidArgumentException $e) {
            return $this->responder->error($response, $e->getMessage(), 422);
        }
    }
}
