<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type Me from Types
 * @phpstan-import-type Profile from Types
 */
final class Account
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * Check a key: its app, its permissions and its spending.
     *
     * @return Me
     * @throws HubException
     */
    public function me(): array
    {
        return $this->http->send('GET', '/me');
    }

    /**
     * Get the agent's profile. Needs `profile:read`.
     *
     * @return Profile
     * @throws HubException
     */
    public function profile(): array
    {
        return $this->http->send('GET', '/profile');
    }
}
