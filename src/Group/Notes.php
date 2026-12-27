<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type Note from Types
 * @phpstan-import-type NoteCreate from Types
 * @phpstan-import-type NoteList from Types
 */
final class Notes
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List a contact's notes. Needs `notes:read`.
     *
     * @return NoteList
     * @throws HubException
     */
    public function list(int $contactId): array
    {
        return $this->http->send('GET', '/contacts/' . $contactId . '/notes');
    }

    /**
     * Add a note to a contact. Needs `notes:write`.
     *
     * @param NoteCreate $body
     * @return Note
     * @throws HubException
     */
    public function create(int $contactId, array $body, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/contacts/' . $contactId . '/notes', body: $body, key: $idempotencyKey ?? Http::newKey());
    }
}
