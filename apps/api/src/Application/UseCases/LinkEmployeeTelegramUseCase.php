<?php

declare(strict_types=1);

namespace TaskFlow\Application\UseCases;

use InvalidArgumentException;
use TaskFlow\Domain\Repositories\EmployeeRepositoryInterface;

final class LinkEmployeeTelegramUseCase
{
    public function __construct(private readonly EmployeeRepositoryInterface $employees)
    {
    }

    /** @return array<string, mixed> */
    public function execute(string $linkCode, string $chatId): array
    {
        $linkCode = trim($linkCode);
        $chatId = trim($chatId);

        if ($linkCode === '') {
            throw new InvalidArgumentException('Link code is required');
        }

        if ($chatId === '') {
            throw new InvalidArgumentException('Chat ID is required');
        }

        $employee = $this->employees->findActiveByTelegramLinkCode($linkCode);
        if ($employee === null) {
            throw new InvalidArgumentException('Invalid link code');
        }

        $this->employees->attachTelegramChatId((int) $employee['id'], $chatId);

        $employee['telegram_chat_id'] = $chatId;

        return $employee;
    }
}
