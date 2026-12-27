# The Black Sheep Hub API for PHP

Work with one StepStone agent's CRM: contacts, tasks, deals, appointments, campaigns and lead lists.

[Documentation](https://theblacksheephub.com/developers/docs) · [Get a key](https://theblacksheephub.com/developers)

## Install

```bash
composer require blacksheep-developers/hub
```

Needs PHP 8.1 or newer.

## Use it

```php
use BlackSheep\Hub\BlackSheepHub;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Webhook;

$hub = new BlackSheepHub((string) getenv('HUB_API_KEY'));

foreach ($hub->contacts->all(['q' => 'Garcia']) as $contact) {
    echo $contact['first_name'], ' ', $contact['phone'], "\n";
}
```

A `bsk_test_` key works with made-up data. A `bsk_live_` key works with the agent's real CRM, once the agent and StepStone have approved your app. Keep keys on your server, never in a web page or a phone app.

## Add and change

```php
$contact = $hub->contacts->create(['first_name' => 'Ana', 'email' => 'ana@example.com']);
$hub->tasks->create(['title' => 'Call Ana', 'contact_id' => $contact['id'], 'due_date' => '2027-03-04']);
$hub->contacts->update($contact['id'], ['city' => 'Waco', 'phone' => null]); // null empties a value
```

## Errors

```php
try {
    $hub->contacts->get(404);
} catch (HubException $error) {
    echo $error->status, ' ', $error->errorCode, ' ', $error->getMessage(), ' ', $error->requestId, "\n";
}
```

Calls that are safe to repeat are tried up to two more times when the Hub is busy or cannot be reached.

## Buying leads

```php
$key = 'order-1042'; // your own order number: send it again if you retry
$order = $hub->lists->buy(7, ['max_leads' => 10], $key);
echo $order['bought'], ' ', $order['cost_cents'], "\n";
```

This spends the agent's money. The key makes sure one order is placed once, however many times you send it.

## Webhooks

```php
// $body: file_get_contents('php://input'). $signature: $_SERVER['HTTP_HUB_SIGNATURE'].
$event = Webhook::verify($body, $signature, $secret);
echo $event['type'], ' ', $event['data']['id'], "\n";
```

An error here means the notice did not come from the Hub: answer 400 and ignore it.

## Changing this library

It is made from the API's own description, so changes made here are overwritten. Tell us about a problem in Issues. MIT license.
