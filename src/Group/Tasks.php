<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type Task from Types
 * @phpstan-import-type TaskCreate from Types
 * @phpstan-import-type TaskPage from Types
 * @phpstan-import-type TaskPeople from Types
 * @phpstan-import-type TaskUpdate from Types
 */
final class Tasks
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List tasks. Needs `tasks:read`.
     *
     * @param array{limit?: int, cursor?: string|null, status?: 'pending'|'in_progress'|'completed'|null, contact_id?: int|null, due_before?: string|null} $query
     * @return TaskPage
     * @throws HubException
     */
    public function list(array $query = []): array
    {
        return $this->http->send('GET', '/tasks', query: $query);
    }

    /**
     * List tasks, page after page. Needs `tasks:read`.
     *
     * @param array{limit?: int, status?: 'pending'|'in_progress'|'completed'|null, contact_id?: int|null, due_before?: string|null} $query
     * @return \Generator<int, Task>
     * @throws HubException
     */
    public function all(array $query = []): \Generator
    {
        return $this->http->pages('/tasks', $query);
    }

    /**
     * Add a task. Needs `tasks:write`.
     *
     * @param TaskCreate $body
     * @return Task
     * @throws HubException
     */
    public function create(array $body, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/tasks', body: $body, key: $idempotencyKey ?? Http::newKey());
    }

    /**
     * List who a task can be given to. Needs `tasks:read`.
     *
     * @return TaskPeople
     * @throws HubException
     */
    public function people(): array
    {
        return $this->http->send('GET', '/tasks/people');
    }

    /**
     * Get a task. Needs `tasks:read`.
     *
     * @return Task
     * @throws HubException
     */
    public function get(int $taskId): array
    {
        return $this->http->send('GET', '/tasks/' . $taskId);
    }

    /**
     * Change, finish or reopen a task. Needs `tasks:write`.
     *
     * @param TaskUpdate $body
     * @return Task
     * @throws HubException
     */
    public function update(int $taskId, array $body): array
    {
        return $this->http->send('PATCH', '/tasks/' . $taskId, body: $body);
    }

    /**
     * Remove a task. Needs `tasks:write`.
     *
     * @throws HubException
     */
    public function delete(int $taskId): void
    {
        $this->http->send('DELETE', '/tasks/' . $taskId);
    }
}
