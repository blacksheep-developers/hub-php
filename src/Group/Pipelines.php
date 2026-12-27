<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type PipelineList from Types
 */
final class Pipelines
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List pipelines and their stages. Needs `deals:read`.
     *
     * @return PipelineList
     * @throws HubException
     */
    public function list(): array
    {
        return $this->http->send('GET', '/pipelines');
    }
}
