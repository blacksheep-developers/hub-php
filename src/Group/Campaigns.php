<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type CampaignAdd from Types
 * @phpstan-import-type CampaignContact from Types
 * @phpstan-import-type CampaignContactPage from Types
 * @phpstan-import-type CampaignList from Types
 */
final class Campaigns
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List campaigns. Needs `campaigns:read`.
     *
     * @return CampaignList
     * @throws HubException
     */
    public function list(): array
    {
        return $this->http->send('GET', '/campaigns');
    }

    /**
     * List who is in a campaign. Needs `campaigns:read`.
     *
     * @param array{limit?: int, cursor?: string|null} $query
     * @return CampaignContactPage
     * @throws HubException
     */
    public function listContacts(int $campaignId, array $query = []): array
    {
        return $this->http->send('GET', '/campaigns/' . $campaignId . '/contacts', query: $query);
    }

    /**
     * List who is in a campaign, page after page. Needs `campaigns:read`.
     *
     * @param array{limit?: int} $query
     * @return \Generator<int, CampaignContact>
     * @throws HubException
     */
    public function listContactsAll(int $campaignId, array $query = []): \Generator
    {
        return $this->http->pages('/campaigns/' . $campaignId . '/contacts', $query);
    }

    /**
     * Put a contact in a campaign. Needs `campaigns:write`.
     *
     * @param CampaignAdd $body
     * @return CampaignContact
     * @throws HubException
     */
    public function addContact(int $campaignId, array $body, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/campaigns/' . $campaignId . '/contacts', body: $body, key: $idempotencyKey ?? Http::newKey());
    }

    /**
     * Stop a campaign for a contact. Needs `campaigns:write`.
     *
     * @throws HubException
     */
    public function stopContact(int $campaignId, int $contactId): void
    {
        $this->http->send('DELETE', '/campaigns/' . $campaignId . '/contacts/' . $contactId);
    }
}
