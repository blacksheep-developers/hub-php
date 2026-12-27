<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub\Group;

use BlackSheep\Hub\Http;
use BlackSheep\Hub\HubException;
use BlackSheep\Hub\Types;

/**
 * @phpstan-import-type Appointment from Types
 * @phpstan-import-type AppointmentCreate from Types
 * @phpstan-import-type AppointmentMove from Types
 * @phpstan-import-type AppointmentPage from Types
 */
final class Appointments
{
    public function __construct(private readonly Http $http)
    {
    }

    /**
     * List appointments. Needs `appointments:read`.
     *
     * @param array{limit?: int, cursor?: string|null, contact_id?: int|null, status?: 'set'|'canceled'|null, starts_after?: string|\DateTimeInterface|null} $query
     * @return AppointmentPage
     * @throws HubException
     */
    public function list(array $query = []): array
    {
        return $this->http->send('GET', '/appointments', query: $query);
    }

    /**
     * List appointments, page after page. Needs `appointments:read`.
     *
     * @param array{limit?: int, contact_id?: int|null, status?: 'set'|'canceled'|null, starts_after?: string|\DateTimeInterface|null} $query
     * @return \Generator<int, Appointment>
     * @throws HubException
     */
    public function all(array $query = []): \Generator
    {
        return $this->http->pages('/appointments', $query);
    }

    /**
     * Book an appointment. Needs `appointments:write`.
     *
     * @param AppointmentCreate $body
     * @return Appointment
     * @throws HubException
     */
    public function create(array $body, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/appointments', body: $body, key: $idempotencyKey ?? Http::newKey());
    }

    /**
     * Get an appointment. Needs `appointments:read`.
     *
     * @return Appointment
     * @throws HubException
     */
    public function get(int $appointmentId): array
    {
        return $this->http->send('GET', '/appointments/' . $appointmentId);
    }

    /**
     * Move an appointment to another time. Needs `appointments:write`.
     *
     * @param AppointmentMove $body
     * @return Appointment
     * @throws HubException
     */
    public function move(int $appointmentId, array $body): array
    {
        return $this->http->send('PATCH', '/appointments/' . $appointmentId, body: $body);
    }

    /**
     * Cancel an appointment. Needs `appointments:write`.
     *
     * @return Appointment
     * @throws HubException
     */
    public function cancel(int $appointmentId, ?string $idempotencyKey = null): array
    {
        return $this->http->send('POST', '/appointments/' . $appointmentId . '/cancel', key: $idempotencyKey ?? Http::newKey());
    }
}
