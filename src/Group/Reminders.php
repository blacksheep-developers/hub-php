<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type Reminder from Types
 * @phpstan-import-type ReminderCreate from Types
 * @phpstan-import-type ReminderPage from Types
 * @phpstan-import-type ReminderUpdate from Types
 */
final class Reminders
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List reminders. Needs `reminders:read`.
     *
     * @param array{limit?: int, cursor?: string|null, completed?: bool|null} $query
     * @return ReminderPage
     * @throws HubException
     */
    public function list(array $query = []): array
    {
        return $this->http->send('GET', '/reminders', query: $query);
    }

    /**
     * List reminders, page after page. Needs `reminders:read`.
     *
     * @param array{limit?: int, completed?: bool|null} $query
     * @return \Generator<int, Reminder>
     * @throws HubException
     */
    public function all(array $query = []): \Generator
    {
        return $this->http->pages('/reminders', $query);
    }

    /**
     * Add a reminder. Needs `reminders:write`.
     *
     * @param ReminderCreate $body
     * @return Reminder
     * @throws HubException
     */
    public function create(array $body, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/reminders', body: $body, key: $idempotencyKey ?? Http::newKey());
    }

    /**
     * Get a reminder. Needs `reminders:read`.
     *
     * @return Reminder
     * @throws HubException
     */
    public function get(int $reminderId): array
    {
        return $this->http->send('GET', '/reminders/' . $reminderId);
    }

    /**
     * Change, finish or reopen a reminder. Needs `reminders:write`.
     *
     * @param ReminderUpdate $body
     * @return Reminder
     * @throws HubException
     */
    public function update(int $reminderId, array $body): array
    {
        return $this->http->send('PATCH', '/reminders/' . $reminderId, body: $body);
    }

    /**
     * Remove a reminder. Needs `reminders:write`.
     *
     * @throws HubException
     */
    public function delete(int $reminderId): void
    {
        $this->http->send('DELETE', '/reminders/' . $reminderId);
    }
}
