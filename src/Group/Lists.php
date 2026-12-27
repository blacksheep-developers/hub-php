<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type BuyLeads from Types
 * @phpstan-import-type Contact from Types
 * @phpstan-import-type ContactPage from Types
 * @phpstan-import-type LeadListPage from Types
 * @phpstan-import-type Purchase from Types
 */
final class Lists
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List lead lists. Needs `lists:read`.
     *
     * @return LeadListPage
     * @throws HubException
     */
    public function list(): array
    {
        return $this->http->send('GET', '/lists');
    }

    /**
     * List who is on a lead list. Needs `lists:read`.
     *
     * @param array{limit?: int, cursor?: string|null} $query
     * @return ContactPage
     * @throws HubException
     */
    public function listContacts(int $listId, array $query = []): array
    {
        return $this->http->send('GET', '/lists/' . $listId . '/contacts', query: $query);
    }

    /**
     * List who is on a lead list, page after page. Needs `lists:read`.
     *
     * @param array{limit?: int} $query
     * @return \Generator<int, Contact>
     * @throws HubException
     */
    public function listContactsAll(int $listId, array $query = []): \Generator
    {
        return $this->http->pages('/lists/' . $listId . '/contacts', $query);
    }

    /**
     * Buy more leads for a list, from the agent's wallet. Needs `leads:buy`.
     *
     * @param BuyLeads $body
     * @return Purchase
     * @throws HubException
     */
    public function buy(int $listId, array $body, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/lists/' . $listId . '/buy', body: $body, key: $idempotencyKey ?? Http::newKey());
    }
}
