<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type Group from Types
 * @phpstan-import-type GroupAdd from Types
 * @phpstan-import-type GroupCreate from Types
 * @phpstan-import-type GroupList from Types
 */
final class Groups
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List groups. Needs `contacts:read`.
     *
     * @return GroupList
     * @throws HubException
     */
    public function list(): array
    {
        return $this->http->send('GET', '/groups');
    }

    /**
     * Add a group. Needs `contacts:write`.
     *
     * @param GroupCreate $body
     * @return Group
     * @throws HubException
     */
    public function create(array $body, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/groups', body: $body, key: $idempotencyKey ?? Http::newKey());
    }

    /**
     * Get a group. Needs `contacts:read`.
     *
     * @return Group
     * @throws HubException
     */
    public function get(int $groupId): array
    {
        return $this->http->send('GET', '/groups/' . $groupId);
    }

    /**
     * Remove a group. Its contacts stay. Needs `contacts:write`.
     *
     * @throws HubException
     */
    public function delete(int $groupId): void
    {
        $this->http->send('DELETE', '/groups/' . $groupId);
    }

    /**
     * Put contacts in a group. Needs `contacts:write`.
     *
     * @param GroupAdd $body
     * @return Group
     * @throws HubException
     */
    public function addContacts(int $groupId, array $body, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/groups/' . $groupId . '/contacts', body: $body, key: $idempotencyKey ?? Http::newKey());
    }

    /**
     * Take a contact out of a group. Needs `contacts:write`.
     *
     * @throws HubException
     */
    public function removeContact(int $groupId, int $contactId): void
    {
        $this->http->send('DELETE', '/groups/' . $groupId . '/contacts/' . $contactId);
    }
}
