<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type CeClassList from Types
 */
final class Classes
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List upcoming CE classes. Needs `classes:read`.
     *
     * @return CeClassList
     * @throws HubException
     */
    public function list(): array
    {
        return $this->http->send('GET', '/classes');
    }
}
