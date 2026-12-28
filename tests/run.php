<?php

declare(strict_types=1);

use BlackSheep\Hub\BlackSheepHub;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Webhook;

error_reporting(E_ALL);
set_error_handler(static function (int $level, string $why, string $file, int $line): never {
    throw new ErrorException($why, 0, $level, $file, $line);
});
spl_autoload_register(static function (string $class): void {
    require __DIR__ . '/../src/' . str_replace(['BlackSheep\\Hub\\', '\\'], ['', '/'], $class) . '.php';
});
require __DIR__ . '/every.php';
require __DIR__ . '/examples.php';

$base = (string) getenv('HUB_TEST_URL');
$client = static fn (string $key = 'bsk_test_full'): BlackSheepHub => new BlackSheepHub($key, baseUrl: $base);
$hub = $client();

function same(mixed $want, mixed $got): void
{
    if ($want !== $got) {
        throw new LogicException('wanted ' . json_encode($want) . ', got ' . json_encode($got));
    }
}

function refused(callable $call): HubException
{
    try {
        $call();
    } catch (HubException $e) {
        return $e;
    }
    throw new LogicException('it was not refused');
}

every($hub);
every($client('bsk_test_empty'));

$samples = require __DIR__ . '/samples.php';
$samples['connect']();
examples($hub);
foreach (['read', 'write', 'errors', 'buy'] as $name) {
    $samples[$name]($hub);
}

same([1, 2, 3, 4, 5], array_column(iterator_to_array($hub->contacts->all(['limit' => 2]), false), 'id'));

$made = $hub->contacts->create(['first_name' => 'Zoë', 'email' => null]);
same(['Zoë', null, true], [$made['first_name'], $made['email'], $made['phone'] !== null]);
same(null, $hub->contacts->update(3, ['phone' => null])['phone']);

$error = refused(static fn () => $hub->contacts->get(404));
same([404, 'not_found', 'contact_id', 'req_mock'], [$error->status, $error->errorCode, $error->field, $error->requestId]);
same('unauthenticated', refused(static fn () => $client('wrong')->contacts->get(7))->errorCode);

same(true, $hub->contacts->get(429)['id'] > 0);
same('Flaky', $hub->contacts->create(['first_name' => 'Flaky'])['first_name']);
same('try 1', refused(static fn () => $hub->contacts->delete(502))->getMessage());

$away = new BlackSheepHub('bsk_test_x', baseUrl: 'http://127.0.0.1:1', maxRetries: 0);
$error = refused(static fn () => $away->contacts->get(7));
same([0, 'connection'], [$error->status, $error->errorCode]);

$body = '{"id":"evt_1","type":"contact.created","occurred_at":"2027-03-04T15:30:00Z","data":{"id":7}}';
$sign = static fn (int $at): string => "t={$at},v1=" . hash_hmac('sha256', "{$at}.{$body}", 'whsec');
same('contact.created', $samples['webhook']($body, $sign(time()), 'whsec')['type']);
same(7, Webhook::verify($body, $sign(time()), 'whsec')['data']['id']);
foreach ([["{$body} ", $sign(time())], [$body, $sign(time() - 600)], [$body, '']] as [$payload, $signature]) {
    same('bad_signature', refused(static fn () => Webhook::verify($payload, $signature, 'whsec'))->errorCode);
}

echo "all good\n";
