<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type DealAnalysis from Types
 * @phpstan-import-type DealQuestion from Types
 * @phpstan-import-type PropertyRecord from Types
 * @phpstan-import-type RecordQuestion from Types
 */
final class Homes
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * Analyze a deal. Needs `analysis:read`.
     *
     * @param DealQuestion $body
     * @return DealAnalysis
     * @throws HubException
     */
    public function analyzeDeal(array $body): array
    {
        return $this->http->send('POST', '/deal-analysis', body: $body);
    }

    /**
     * Look up a county property record. Needs `property:read`.
     *
     * @param RecordQuestion $body
     * @return PropertyRecord
     * @throws HubException
     */
    public function getPropertyRecord(array $body): array
    {
        return $this->http->send('POST', '/property-record', body: $body);
    }
}
