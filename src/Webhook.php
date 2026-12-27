<?php

declare(strict_types=1);

namespace BlackSheep\Hub;

final class Webhook
{
    /**
     * Check that a webhook came from the Hub, and read it.
     *
     * @param string $payload the raw request body: file_get_contents('php://input')
     * @return array{id: string, type: string, occurred_at: string, data: array<string, mixed>}
     * @throws HubException when it is not ours
     */
    public static function verify(string $payload, string $signature, #[\SensitiveParameter] string $secret, int $tolerance = 300, ?int $now = null): array
    {
        if (!preg_match('/^t=(\d+),v1=([0-9a-f]{64})$/', trim($signature), $parts)) {
            throw new HubException('The Hub-Signature header is missing or not readable.', errorCode: 'bad_signature');
        }
        if (!hash_equals(hash_hmac('sha256', $parts[1] . '.' . $payload, $secret), $parts[2])) {
            throw new HubException('The signature does not match.', errorCode: 'bad_signature');
        }
        if (abs(($now ?? time()) - (int) $parts[1]) > $tolerance) {
            throw new HubException('The webhook is too old.', errorCode: 'bad_signature');
        }
        return json_decode($payload, true, 512, JSON_THROW_ON_ERROR);
    }
}
