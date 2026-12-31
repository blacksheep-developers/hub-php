<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

function examples(BlackSheep\Hub\BlackSheepHub $hub): void
{
    // all reads every page. list reads one.
    foreach ($hub->contacts->all() as $contact) {
        echo $contact['id'], ' ', $contact['first_name'], "\n";
    }
    $contact = $hub->contacts->create([
        'first_name' => 'Ana',
        'last_name' => 'Garcia',
        'email' => 'ana@example.com',
    ]);
    echo $contact['id'], ' ', $contact['first_name'], "\n";
    $contact = $hub->contacts->get(4021);
    echo $contact['id'], ' ', $contact['first_name'], "\n";
    $contact = $hub->contacts->update(4021, ['last_name' => 'Garcia']);
    echo $contact['id'], ' ', $contact['first_name'], "\n";
    $hub->contacts->delete(4021);
    $contact = $hub->contacts->merge(4021, ['duplicate_id' => 4022]);
    echo $contact['id'], ' ', $contact['first_name'], "\n";
    foreach ($hub->groups->list()['data'] as $group) {
        echo $group['id'], ' ', $group['name'], "\n";
    }
    $group = $hub->groups->create([
        'name' => 'Spring sellers',
        'description' => 'Ask about the roof',
    ]);
    echo $group['id'], ' ', $group['name'], "\n";
    $group = $hub->groups->get(7);
    echo $group['id'], ' ', $group['name'], "\n";
    $hub->groups->delete(7);
    $group = $hub->groups->addContacts(7, ['contact_ids' => [4021]]);
    echo $group['id'], ' ', $group['name'], "\n";
    $hub->groups->removeContact(7, 4021);
    foreach ($hub->notes->list(4021)['data'] as $note) {
        echo $note['id'], ' ', $note['text'], "\n";
    }
    $note = $hub->notes->create(4021, ['text' => 'Left a voicemail', 'pinned' => false]);
    echo $note['id'], ' ', $note['text'], "\n";
    // all reads every page. list reads one.
    foreach ($hub->messages->all(4021) as $message) {
        echo $message['id'], ' ', $message['text'], "\n";
    }
    $message = $hub->messages->send(4021, [
        'channel' => 'text',
        'text' => 'Is Thursday at 2 still good?',
    ], 'order-1042');
    echo $message['id'], ' ', $message['text'], "\n";
    // all reads every page. list reads one.
    foreach ($hub->tasks->all() as $task) {
        echo $task['id'], ' ', $task['title'], "\n";
    }
    $task = $hub->tasks->create([
        'title' => 'Call Ana',
        'description' => 'Ask about the roof',
        'due_date' => '2027-03-04',
    ]);
    echo $task['id'], ' ', $task['title'], "\n";
    foreach ($hub->tasks->people()['data'] as $person) {
        echo $person['id'], ' ', $person['name'], "\n";
    }
    $task = $hub->tasks->get(7);
    echo $task['id'], ' ', $task['title'], "\n";
    $task = $hub->tasks->update(7, ['description' => 'Ask about the roof']);
    echo $task['id'], ' ', $task['title'], "\n";
    $hub->tasks->delete(7);
    // all reads every page. list reads one.
    foreach ($hub->reminders->all() as $reminder) {
        echo $reminder['id'], ' ', $reminder['title'], "\n";
    }
    $reminder = $hub->reminders->create([
        'title' => 'Call Ana',
        'remind_at' => '2027-03-04T14:30:00-06:00',
        'description' => 'Ask about the roof',
        'contact_id' => 4021,
    ]);
    echo $reminder['id'], ' ', $reminder['title'], "\n";
    $reminder = $hub->reminders->get(7);
    echo $reminder['id'], ' ', $reminder['title'], "\n";
    $reminder = $hub->reminders->update(7, ['title' => 'Call Ana']);
    echo $reminder['id'], ' ', $reminder['title'], "\n";
    $hub->reminders->delete(7);
    foreach ($hub->pipelines->list()['data'] as $pipeline) {
        echo $pipeline['id'], ' ', $pipeline['name'], "\n";
    }
    // all reads every page. list reads one.
    foreach ($hub->deals->all() as $deal) {
        echo $deal['id'], ' ', $deal['title'], "\n";
    }
    $deal = $hub->deals->create([
        'title' => '100 Sample St',
        'description' => 'Listing for Ana Garcia',
        'deal_type' => 'Listing',
    ]);
    echo $deal['id'], ' ', $deal['title'], "\n";
    $deal = $hub->deals->get(7);
    echo $deal['id'], ' ', $deal['title'], "\n";
    $deal = $hub->deals->update(7, ['description' => 'Listing for Ana Garcia']);
    echo $deal['id'], ' ', $deal['title'], "\n";
    $hub->deals->delete(7);
    // all reads every page. list reads one.
    foreach ($hub->appointments->all() as $appointment) {
        echo $appointment['id'], ' ', $appointment['status'], "\n";
    }
    $appointment = $hub->appointments->create([
        'contact_id' => 4021,
        'starts_at' => '2027-03-04T14:30:00-06:00',
        'place' => '100 Sample St',
        'note' => 'Bring the listing packet',
    ]);
    echo $appointment['id'], ' ', $appointment['status'], "\n";
    $appointment = $hub->appointments->get(7);
    echo $appointment['id'], ' ', $appointment['status'], "\n";
    $appointment = $hub->appointments->move(7, ['starts_at' => '2027-03-04T14:30:00-06:00']);
    echo $appointment['id'], ' ', $appointment['status'], "\n";
    $appointment = $hub->appointments->cancel(7);
    echo $appointment['id'], ' ', $appointment['status'], "\n";
    foreach ($hub->campaigns->list()['data'] as $campaign) {
        echo $campaign['id'], ' ', $campaign['name'], "\n";
    }
    // listContactsAll reads every page. listContacts reads one.
    foreach ($hub->campaigns->listContactsAll(7) as $member) {
        echo $member['contact_id'], ' ', $member['status'], "\n";
    }
    $member = $hub->campaigns->addContact(7, ['contact_id' => 4021]);
    echo $member['contact_id'], ' ', $member['status'], "\n";
    $hub->campaigns->stopContact(7, 4021);
    foreach ($hub->lists->list()['data'] as $leadList) {
        echo $leadList['id'], ' ', $leadList['name'], "\n";
    }
    // listContactsAll reads every page. listContacts reads one.
    foreach ($hub->lists->listContactsAll(7) as $contact) {
        echo $contact['id'], ' ', $contact['first_name'], "\n";
    }
    $order = $hub->lists->buy(7, ['max_leads' => 10], 'order-1042');
    echo $order['bought'], ' ', $order['cost_cents'], "\n";
    $analysis = $hub->homes->analyzeDeal([
        'address' => '100 Sample St, Austin, TX 78701',
        'price_cents' => 17000000,
        'arv_cents' => 41000000,
    ]);
    echo $analysis['best_plan'], ' ', $analysis['condition'], "\n";
    $record = $hub->homes->getPropertyRecord([
        'address' => '100 Sample St, Austin, TX 78701',
        'zip' => '78701',
    ]);
    echo $record['owner_name'], ' ', $record['year_built'], "\n";
    $me = $hub->account->me();
    echo $me['app'], ' ', $me['mode'], "\n";
    $profile = $hub->account->profile();
    echo $profile['name'], ' ', $profile['email'], "\n";
    // all reads every page. list reads one.
    foreach ($hub->transactions->all() as $transaction) {
        echo $transaction['id'], ' ', $transaction['status'], "\n";
    }
    foreach ($hub->events->list()['data'] as $hubEvent) {
        echo $hubEvent['id'], ' ', $hubEvent['title'], "\n";
    }
    foreach ($hub->classes->list()['data'] as $ceClass) {
        echo $ceClass['id'], ' ', $ceClass['name'], "\n";
    }
    $report = $hub->reports->kpis();
    echo $report['from_month'], ' ', $report['to_month'], "\n";
    foreach ($hub->reports->marketing()['data'] as $row) {
        echo $row['name'], ' ', $row['profit_cents'], "\n";
    }
    // mailCampaignsAll reads every page. mailCampaigns reads one.
    foreach ($hub->reports->mailCampaignsAll() as $mailCampaign) {
        echo $mailCampaign['name'], ' ', $mailCampaign['responses'], "\n";
    }
    $mailCampaign = $hub->reports->mailCampaign(7);
    echo $mailCampaign['name'], ' ', $mailCampaign['responses'], "\n";
    foreach ($hub->webhooks->list()['data'] as $webhook) {
        echo $webhook['id'], ' ', $webhook['status'], "\n";
    }
    $webhook = $hub->webhooks->create([
        'url' => 'https://example.com/hub-webhook',
        'events' => ['contact.created', 'task.completed'],
    ]);
    echo $webhook['id'], ' ', $webhook['secret'], "\n";
    $hub->webhooks->delete(7);
    $webhook = $hub->webhooks->enable(7);
    echo $webhook['id'], ' ', $webhook['status'], "\n";
    $ping = $hub->webhooks->test(7);
    echo $ping['event_id'], "\n";
    // deliveriesAll reads every page. deliveries reads one.
    foreach ($hub->webhooks->deliveriesAll(7) as $delivery) {
        echo $delivery['event'], ' ', $delivery['status'], "\n";
    }
}
