<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type Delivery from Types
 * @phpstan-import-type DeliveryPage from Types
 * @phpstan-import-type HubWebhook from Types
 * @phpstan-import-type NewWebhook from Types
 * @phpstan-import-type Ping from Types
 * @phpstan-import-type WebhookCreate from Types
 * @phpstan-import-type WebhookList from Types
 */
final class Webhooks
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List webhooks. Needs `webhooks:manage`.
     *
     * @return WebhookList
     * @throws HubException
     */
    public function list(): array
    {
        return $this->http->send('GET', '/webhooks');
    }

    /**
     * Add a webhook. Needs `webhooks:manage`.
     *
     * @param WebhookCreate $body
     * @return NewWebhook
     * @throws HubException
     */
    public function create(array $body): array
    {
        return $this->http->send('POST', '/webhooks', body: $body);
    }

    /**
     * Remove a webhook. Needs `webhooks:manage`.
     *
     * @throws HubException
     */
    public function delete(int $webhookId): void
    {
        $this->http->send('DELETE', '/webhooks/' . $webhookId);
    }

    /**
     * Turn a webhook back on. Needs `webhooks:manage`.
     *
     * @return HubWebhook
     * @throws HubException
     */
    public function enable(int $webhookId): array
    {
        return $this->http->send('POST', '/webhooks/' . $webhookId . '/enable');
    }

    /**
     * Send a test notice. Needs `webhooks:manage`.
     *
     * @return Ping
     * @throws HubException
     */
    public function test(int $webhookId, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/webhooks/' . $webhookId . '/test', key: $idempotencyKey ?? Http::newKey());
    }

    /**
     * See what was sent and what you answered. Needs `webhooks:manage`.
     *
     * @param array{limit?: int, cursor?: string|null} $query
     * @return DeliveryPage
     * @throws HubException
     */
    public function deliveries(int $webhookId, array $query = []): array
    {
        return $this->http->send('GET', '/webhooks/' . $webhookId . '/deliveries', query: $query);
    }

    /**
     * See what was sent and what you answered, page after page. Needs `webhooks:manage`.
     *
     * @param array{limit?: int} $query
     * @return \Generator<int, Delivery>
     * @throws HubException
     */
    public function deliveriesAll(int $webhookId, array $query = []): \Generator
    {
        return $this->http->pages('/webhooks/' . $webhookId . '/deliveries', $query);
    }
}
