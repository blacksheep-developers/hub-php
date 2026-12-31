<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type Contact from Types
 * @phpstan-import-type ContactCreate from Types
 * @phpstan-import-type ContactMerge from Types
 * @phpstan-import-type ContactPage from Types
 * @phpstan-import-type ContactUpdate from Types
 */
final class Contacts
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List contacts. Needs `contacts:read`.
     *
     * @param array{limit?: int, cursor?: string|null, email?: string|null, phone?: string|null, q?: string|null, updated_since?: string|\DateTimeInterface|null, group_id?: int|null} $query
     * @return ContactPage
     * @throws HubException
     */
    public function list(array $query = []): array
    {
        return $this->http->send('GET', '/contacts', query: $query);
    }

    /**
     * List contacts, page after page. Needs `contacts:read`.
     *
     * @param array{limit?: int, email?: string|null, phone?: string|null, q?: string|null, updated_since?: string|\DateTimeInterface|null, group_id?: int|null} $query
     * @return \Generator<int, Contact>
     * @throws HubException
     */
    public function all(array $query = []): \Generator
    {
        return $this->http->pages('/contacts', $query);
    }

    /**
     * Add a contact. Needs `contacts:write`.
     *
     * @param ContactCreate $body
     * @return Contact
     * @throws HubException
     */
    public function create(array $body, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/contacts', body: $body, key: $idempotencyKey ?? Http::newKey());
    }

    /**
     * Get a contact. Needs `contacts:read`.
     *
     * @return Contact
     * @throws HubException
     */
    public function get(int $contactId): array
    {
        return $this->http->send('GET', '/contacts/' . $contactId);
    }

    /**
     * Change a contact. Needs `contacts:write`.
     *
     * @param ContactUpdate $body
     * @return Contact
     * @throws HubException
     */
    public function update(int $contactId, array $body): array
    {
        return $this->http->send('PATCH', '/contacts/' . $contactId, body: $body);
    }

    /**
     * Remove a contact. Needs `contacts:write`.
     *
     * @throws HubException
     */
    public function delete(int $contactId): void
    {
        $this->http->send('DELETE', '/contacts/' . $contactId);
    }

    /**
     * Merge a duplicate into a contact. Needs `contacts:write`.
     *
     * @param ContactMerge $body
     * @return Contact
     * @throws HubException
     */
    public function merge(int $contactId, array $body): array
    {
        return $this->http->send('POST', '/contacts/' . $contactId . '/merge', body: $body);
    }
}
