<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type Deal from Types
 * @phpstan-import-type DealCreate from Types
 * @phpstan-import-type DealPage from Types
 * @phpstan-import-type DealUpdate from Types
 */
final class Deals
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List deals. Needs `deals:read`.
     *
     * @param array{limit?: int, cursor?: string|null, pipeline_id?: int|null, contact_id?: int|null, archived?: bool} $query
     * @return DealPage
     * @throws HubException
     */
    public function list(array $query = []): array
    {
        return $this->http->send('GET', '/deals', query: $query);
    }

    /**
     * List deals, page after page. Needs `deals:read`.
     *
     * @param array{limit?: int, pipeline_id?: int|null, contact_id?: int|null, archived?: bool} $query
     * @return \Generator<int, Deal>
     * @throws HubException
     */
    public function all(array $query = []): \Generator
    {
        return $this->http->pages('/deals', $query);
    }

    /**
     * Add a deal. Needs `deals:write`.
     *
     * @param DealCreate $body
     * @return Deal
     * @throws HubException
     */
    public function create(array $body, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/deals', body: $body, key: $idempotencyKey ?? Http::newKey());
    }

    /**
     * Get a deal. Needs `deals:read`.
     *
     * @return Deal
     * @throws HubException
     */
    public function get(int $dealId): array
    {
        return $this->http->send('GET', '/deals/' . $dealId);
    }

    /**
     * Change or move a deal. Needs `deals:write`.
     *
     * @param DealUpdate $body
     * @return Deal
     * @throws HubException
     */
    public function update(int $dealId, array $body): array
    {
        return $this->http->send('PATCH', '/deals/' . $dealId, body: $body);
    }

    /**
     * Remove a deal. Needs `deals:write`.
     *
     * @throws HubException
     */
    public function delete(int $dealId): void
    {
        $this->http->send('DELETE', '/deals/' . $dealId);
    }
}
