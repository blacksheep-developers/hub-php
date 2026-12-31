<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type Message from Types
 * @phpstan-import-type MessageCreate from Types
 * @phpstan-import-type MessagePage from Types
 */
final class Messages
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List texts and emails with a contact. Needs `messages:read`.
     *
     * @param array{limit?: int, cursor?: string|null} $query
     * @return MessagePage
     * @throws HubException
     */
    public function list(int $contactId, array $query = []): array
    {
        return $this->http->send('GET', '/contacts/' . $contactId . '/messages', query: $query);
    }

    /**
     * List texts and emails with a contact, page after page. Needs `messages:read`.
     *
     * @param array{limit?: int} $query
     * @return \Generator<int, Message>
     * @throws HubException
     */
    public function all(int $contactId, array $query = []): \Generator
    {
        return $this->http->pages('/contacts/' . $contactId . '/messages', $query);
    }

    /**
     * Send one text or email. Needs `messages:send`.
     *
     * @param MessageCreate $body
     * @return Message
     * @throws HubException
     */
    public function send(int $contactId, array $body, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/contacts/' . $contactId . '/messages', body: $body, key: $idempotencyKey ?? Http::newKey());
    }
}
