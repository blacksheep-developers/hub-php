<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub;

/** One agent's Hub. Make a key at theblacksheephub.com/developers. */
final class BlackSheepHub
{
    public readonly Group\Account $account;
    public readonly Group\Contacts $contacts;
    public readonly Group\Groups $groups;
    public readonly Group\Messages $messages;
    public readonly Group\Notes $notes;
    public readonly Group\Tasks $tasks;
    public readonly Group\Reminders $reminders;
    public readonly Group\Pipelines $pipelines;
    public readonly Group\Deals $deals;
    public readonly Group\Appointments $appointments;
    public readonly Group\Campaigns $campaigns;
    public readonly Group\Lists $lists;
    public readonly Group\Homes $homes;
    public readonly Group\Reports $reports;
    public readonly Group\Transactions $transactions;
    public readonly Group\Events $events;
    public readonly Group\Classes $classes;
    public readonly Group\Webhooks $webhooks;

    public function __construct(
        #[\SensitiveParameter] string $apiKey,
        string $baseUrl = Http::BASE_URL,
        int $timeout = 30,
        int $maxRetries = 2,
    ) {
        $http = new Http($apiKey, $baseUrl, $timeout, $maxRetries);
        $this->account = new Group\Account($http);
        $this->contacts = new Group\Contacts($http);
        $this->groups = new Group\Groups($http);
        $this->messages = new Group\Messages($http);
        $this->notes = new Group\Notes($http);
        $this->tasks = new Group\Tasks($http);
        $this->reminders = new Group\Reminders($http);
        $this->pipelines = new Group\Pipelines($http);
        $this->deals = new Group\Deals($http);
        $this->appointments = new Group\Appointments($http);
        $this->campaigns = new Group\Campaigns($http);
        $this->lists = new Group\Lists($http);
        $this->homes = new Group\Homes($http);
        $this->reports = new Group\Reports($http);
        $this->transactions = new Group\Transactions($http);
        $this->events = new Group\Events($http);
        $this->classes = new Group\Classes($http);
        $this->webhooks = new Group\Webhooks($http);
    }
}
