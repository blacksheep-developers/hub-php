<?php

declare(strict_types=1);

// The code shown in the README and at theblacksheephub.com/developers/docs. Tested with the rest.

use BlackSheep\Hub\BlackSheepHub;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Webhook;

return [
    'connect' => static function (): BlackSheepHub {
        // sample: connect
        $hub = new BlackSheepHub((string) getenv('HUB_API_KEY'));
        // sample end
        return $hub;
    },
    'read' => static function (BlackSheepHub $hub): void {
        // sample: read
        foreach ($hub->contacts->all(['q' => 'Garcia']) as $contact) {
            echo $contact['first_name'], ' ', $contact['phone'], "\n";
        }
        // sample end
    },
    'write' => static function (BlackSheepHub $hub): void {
        // sample: write
        $contact = $hub->contacts->create(['first_name' => 'Ana', 'email' => 'ana@example.com']);
        $hub->tasks->create(['title' => 'Call Ana', 'contact_id' => $contact['id'], 'due_date' => '2027-03-04']);
        $hub->contacts->update($contact['id'], ['city' => 'Waco', 'phone' => null]); // null empties a value
        // sample end
    },
    'errors' => static function (BlackSheepHub $hub): void {
        // sample: errors
        try {
            $hub->contacts->get(404);
        } catch (HubException $error) {
            echo $error->status, ' ', $error->errorCode, ' ', $error->getMessage(), ' ', $error->requestId, "\n";
        }
        // sample end
    },
    'buy' => static function (BlackSheepHub $hub): void {
        // sample: buy
        $key = 'order-1042'; // your own order number: send it again if you retry
        $order = $hub->lists->buy(7, ['max_leads' => 10], $key);
        echo $order['bought'], ' ', $order['cost_cents'], "\n";
        // sample end
    },
    'webhook' => static function (string $body, string $signature, string $secret): array {
        // sample: webhook
        // $body: file_get_contents('php://input'). $signature: $_SERVER['HTTP_HUB_SIGNATURE'].
        $event = Webhook::verify($body, $signature, $secret);
        echo $event['type'], ' ', $event['data']['id'], "\n";
        // sample end
        return $event;
    },
];
