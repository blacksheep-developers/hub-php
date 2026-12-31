<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type KpiReport from Types
 * @phpstan-import-type MailCampaign from Types
 * @phpstan-import-type MailCampaignDetail from Types
 * @phpstan-import-type MailCampaignPage from Types
 * @phpstan-import-type MarketingReport from Types
 */
final class Reports
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * Read the KPI dashboard, month by month. Needs `reports:read`.
     *
     * @param array{from_month?: string|null, to_month?: string|null, source?: string|null} $query
     * @return KpiReport
     * @throws HubException
     */
    public function kpis(array $query = []): array
    {
        return $this->http->send('GET', '/reports/kpis', query: $query);
    }

    /**
     * Read cost, leads, deals and profit by source, channel or campaign. Needs `reports:read`.
     *
     * @param array{by?: 'source'|'channel'|'campaign', period?: '30_days'|'90_days'|'12_months'|'all_time'} $query
     * @return MarketingReport
     * @throws HubException
     */
    public function marketing(array $query = []): array
    {
        return $this->http->send('GET', '/reports/marketing', query: $query);
    }

    /**
     * List mail campaigns and their results. Needs `reports:read`.
     *
     * @param array{limit?: int, cursor?: string|null, status?: 'draft'|'active'|'paused'|'done'|'archived'|null} $query
     * @return MailCampaignPage
     * @throws HubException
     */
    public function mailCampaigns(array $query = []): array
    {
        return $this->http->send('GET', '/mail-campaigns', query: $query);
    }

    /**
     * List mail campaigns and their results, page after page. Needs `reports:read`.
     *
     * @param array{limit?: int, status?: 'draft'|'active'|'paused'|'done'|'archived'|null} $query
     * @return \Generator<int, MailCampaign>
     * @throws HubException
     */
    public function mailCampaignsAll(array $query = []): \Generator
    {
        return $this->http->pages('/mail-campaigns', $query);
    }

    /**
     * Get one mail campaign, piece by piece. Needs `reports:read`.
     *
     * @return MailCampaignDetail
     * @throws HubException
     */
    public function mailCampaign(int $campaignId): array
    {
        return $this->http->send('GET', '/mail-campaigns/' . $campaignId);
    }
}
