<?php

declare(strict_types=1);

namespace BlackSheep\Hub;

/** Sends requests and retries them only when that is safe. */
final class Http
{
    public const VERSION = '1.3.0';
    public const BASE_URL = 'https://theblacksheephub.com/api/developer/v1';

    /** @var callable(float): void */
    private $sleep;

    public function __construct(
        #[\SensitiveParameter] private readonly string $apiKey,
        private readonly string $baseUrl = self::BASE_URL,
        private readonly int $timeout = 30,
        private readonly int $maxRetries = 2,
        ?callable $sleep = null,
    ) {
        if ($apiKey === '') {
            throw new \InvalidArgumentException('Pass your API key.');
        }
        $this->sleep = $sleep ?? static function (float $seconds): void {
            usleep((int) ($seconds * 1_000_000));
        };
    }

    /**
     * @param non-empty-string          $method
     * @param array<string, mixed>      $query
     * @param array<string, mixed>|null $body
     */
    public function send(string $method, string $path, array $query = [], ?array $body = null, ?string $key = null): mixed
    {
        $asked = array_map(self::plain(...), array_filter($query, static fn ($v) => $v !== null));
        $asked = array_map(static fn ($v) => is_bool($v) ? ($v ? 'true' : 'false') : $v, $asked);
        $url = rtrim($this->baseUrl, '/') . $path . ($asked ? '?' . http_build_query($asked, '', '&', PHP_QUERY_RFC3986) : '');
        $headers = ['Authorization: Bearer ' . $this->apiKey, 'Accept: application/json', 'Expect:'];
        $sent = null;
        if ($body !== null) {
            $headers[] = 'Content-Type: application/json';
            $sent = json_encode((object) array_map(self::plain(...), $body), JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES);
        }
        if ($key !== null) {
            $headers[] = 'Idempotency-Key: ' . str_replace(["\r", "\n"], '', $key);
        }
        $repeatable = in_array($method, ['GET', 'PATCH'], true) || $key !== null;
        for ($tried = 0; ; $tried++) {
            $last = $tried >= $this->maxRetries;
            [$status, $text, $got] = $this->once($method, $url, $headers, $sent);
            if ($status >= 200 && $status < 300) {
                return $text === '' ? null : json_decode($text, true, 512, JSON_THROW_ON_ERROR);
            }
            $wait = ctype_digit($got['retry-after'] ?? '') ? (int) $got['retry-after'] : 0;
            $again = in_array($status, [429, 503], true) || ($repeatable && in_array($status, [0, 502, 504], true));
            if (!$again || $last || $wait > 60) {
                throw self::error($status, $text, $got['x-request-id'] ?? null);
            }
            ($this->sleep)($wait > 0 ? (float) $wait : 0.5 * 2 ** $tried);
        }
    }

    /**
     * Every row of a paged list, asking for the next page only when it is needed.
     *
     * @param array<string, mixed> $query
     * @return \Generator<int, mixed>
     */
    public function pages(string $path, array $query): \Generator
    {
        $cursor = null;
        do {
            $page = $this->send('GET', $path, ['cursor' => $cursor] + $query);
            foreach ($page['data'] as $row) {
                yield $row;
            }
            $cursor = $page['next_cursor'];
        } while ($cursor);
    }

    public static function newKey(): string
    {
        return bin2hex(random_bytes(16));
    }

    /**
     * @param non-empty-string $method
     * @param list<string>     $headers
     * @return array{int, string, array<string, string>}
     */
    private function once(string $method, string $url, array $headers, ?string $body): array
    {
        $got = [];
        $curl = curl_init($url);
        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_USERAGENT => 'blacksheep-hub-php/' . self::VERSION,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_FOLLOWLOCATION => false,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HEADERFUNCTION => static function ($_, string $line) use (&$got): int {
                $parts = explode(':', $line, 2);
                if (count($parts) === 2) {
                    $got[strtolower(trim($parts[0]))] = trim($parts[1]);
                }
                return strlen($line);
            },
        ]);
        if ($body !== null) {
            curl_setopt($curl, CURLOPT_POSTFIELDS, $body);
        }
        $text = curl_exec($curl);
        return $text === false ? [0, '', []] : [(int) curl_getinfo($curl, CURLINFO_RESPONSE_CODE), (string) $text, $got];
    }

    private static function plain(mixed $value): mixed
    {
        return $value instanceof \DateTimeInterface ? $value->format(\DateTimeInterface::ATOM) : $value;
    }

    private static function error(int $status, string $text, ?string $requestId): HubException
    {
        if ($status === 0) {
            return new HubException('Could not reach the Black Sheep Hub.');
        }
        $error = json_decode($text, true)['error'] ?? [];
        return new HubException(
            $error['message'] ?? "The Black Sheep Hub answered {$status}.",
            $status,
            $error['code'] ?? 'server_error',
            $error['field'] ?? null,
            $error['request_id'] ?? $requestId,
        );
    }
}
