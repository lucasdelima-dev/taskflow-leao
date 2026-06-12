<?php

declare(strict_types=1);

namespace TaskFlow\Tests\Fakes;

use TaskFlow\Domain\Repositories\EmployeeRepositoryInterface;

final class InMemoryEmployeeRepository implements EmployeeRepositoryInterface
{
    /** @var array<int, array<string, mixed>> */
    private array $items = [];
    private int $nextId = 1;

    public function all(): array
    {
        return array_values(array_reverse($this->items));
    }

    public function findById(int $id): ?array
    {
        foreach ($this->items as $item) {
            if ((int) $item['id'] === $id) {
                return $item;
            }
        }

        return null;
    }

    public function create(array $data): array
    {
        $item = [
            'id' => $this->nextId++,
            'name' => $data['name'],
            'telegram_chat_id' => $data['telegram_chat_id'],
            'telegram_link_code' => $data['telegram_link_code'],
            'phone' => $data['phone'],
            'role' => $data['role'],
            'department' => $data['department'],
            'active' => $data['active'],
        ];

        $this->items[] = $item;

        return $item;
    }

    public function update(int $id, array $data): ?array
    {
        foreach ($this->items as $index => $item) {
            if ((int) $item['id'] !== $id) {
                continue;
            }

            $this->items[$index] = [
                ...$item,
                'name' => $data['name'],
                'telegram_chat_id' => $data['telegram_chat_id'],
                'telegram_link_code' => $data['telegram_link_code'],
                'phone' => $data['phone'],
                'role' => $data['role'],
                'department' => $data['department'],
                'active' => $data['active'],
            ];

            return $this->items[$index];
        }

        return null;
    }

    public function delete(int $id): bool
    {
        foreach ($this->items as $index => $item) {
            if ((int) $item['id'] !== $id) {
                continue;
            }

            $this->items[$index]['active'] = false;
            return true;
        }

        return false;
    }

    public function findActiveByTelegramLinkCode(string $linkCode): ?array
    {
        foreach ($this->items as $item) {
            if (($item['active'] ?? false) && (string) ($item['telegram_link_code'] ?? '') === $linkCode) {
                return $item;
            }
        }

        return null;
    }

    public function attachTelegramChatId(int $employeeId, string $chatId): void
    {
        foreach ($this->items as $index => $item) {
            if ((int) $item['id'] !== $employeeId) {
                continue;
            }

            $this->items[$index]['telegram_chat_id'] = $chatId;
            return;
        }
    }
}
