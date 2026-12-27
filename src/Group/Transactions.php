<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type Transaction from Types
 * @phpstan-import-type TransactionPage from Types
 */
final class Transactions
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List the agent's own transactions. Needs `transactions:read`.
     *
     * @param array{status?: 'open'|'closed', limit?: int, cursor?: string|null} $query
     * @return TransactionPage
     * @throws HubException
     */
    public function list(array $query = []): array
    {
        return $this->http->send('GET', '/transactions', query: $query);
    }

    /**
     * List the agent's own transactions, page after page. Needs `transactions:read`.
     *
     * @param array{status?: 'open'|'closed', limit?: int} $query
     * @return \Generator<int, Transaction>
     * @throws HubException
     */
    public function all(array $query = []): \Generator
    {
        return $this->http->pages('/transactions', $query);
    }
}
