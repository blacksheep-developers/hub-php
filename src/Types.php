<?php

// Made by sdks/generate.py from the API description. Change that, not this.

declare(strict_types=1);

namespace BlackSheep\Hub;

/**
 * The shape of every array this library takes and returns.
 *
 * @phpstan-type Appointment array{id: int, contact_id: int, starts_at: string, minutes: int, place: string, note: string, status: 'set'|'canceled', booked_by: 'agent'|'contact', tell_contact: bool, created_at: string}
 * @phpstan-type AppointmentCreate array{contact_id: int, starts_at: string|\DateTimeInterface, place?: string, note?: string, tell_contact?: bool}
 * @phpstan-type AppointmentMove array{starts_at: string|\DateTimeInterface}
 * @phpstan-type AppointmentPage array{data: list<Appointment>, next_cursor: string|null}
 * @phpstan-type BuyLeads array{max_leads: int}
 * @phpstan-type Campaign array{id: int, name: string, description: string|null, status: string, active_contacts: int, created_at: string}
 * @phpstan-type CampaignAdd array{contact_id: int}
 * @phpstan-type CampaignContact array{id: int, campaign_id: int, contact_id: int, status: string, next_step: int|null, next_step_at: string|null, started_at: string|null}
 * @phpstan-type CampaignContactPage array{data: list<CampaignContact>, next_cursor: string|null}
 * @phpstan-type CampaignList array{data: list<Campaign>, next_cursor: string|null}
 * @phpstan-type CeClass array{id: int, name: string, description: string|null, trec_number: string|null, ce_hours: float, instructor: string|null, starts_at: string|null, ends_at: string|null, timezone: string, format: string|null, price_cents: int, spots_left: int|null, place: string|null, address: string|null, city: string|null, state: string|null, zip: string|null, url: string}
 * @phpstan-type CeClassList array{data: list<CeClass>, next_cursor: string|null}
 * @phpstan-type Contact array{id: int, first_name: string, last_name: string|null, email: string|null, phone: string|null, phone_secondary: string|null, company: string|null, job_title: string|null, address: string|null, city: string|null, state: string|null, zip: string|null, country: string|null, source: string|null, type: string, notes: string|null, tags: list<string>, stage: string|null, do_not_contact: bool, withheld: list<string>, created_at: string, updated_at: string}
 * @phpstan-type ContactCreate array{last_name?: string|null, email?: string|null, phone?: string|null, phone_secondary?: string|null, company?: string|null, job_title?: string|null, address?: string|null, city?: string|null, state?: string|null, zip?: string|null, country?: string|null, source?: string|null, notes?: string|null, type?: string|null, first_name: string}
 * @phpstan-type ContactPage array{data: list<Contact>, next_cursor: string|null}
 * @phpstan-type ContactUpdate array{last_name?: string|null, email?: string|null, phone?: string|null, phone_secondary?: string|null, company?: string|null, job_title?: string|null, address?: string|null, city?: string|null, state?: string|null, zip?: string|null, country?: string|null, source?: string|null, notes?: string|null, type?: string|null, first_name?: string|null}
 * @phpstan-type Deal array{id: int, title: string, description: string|null, deal_type: string|null, status: string|null, contact_id: int|null, pipeline_id: int|null, stage_id: int|null, stage_name: string|null, outcome: 'open'|'won'|'lost', value_cents: int, expected_close_date: string|null, property_address: string|null, property_city: string|null, property_state_id: int|null, property_zip: string|null, arv_cents: int|null, asking_price_cents: int|null, repair_estimate_cents: int|null, offer_cash_cents: int|null, source: string|null, probability: int|null, priority: string|null, earnest_money_due_date: string|null, option_end_date: string|null, inspection_date: string|null, title_commitment_due_date: string|null, title_objection_due_date: string|null, financing_due_date: string|null, assignment_due_date: string|null, buyer_earnest_money_due_date: string|null, dates_done: list<'earnest_money_due_date'|'option_end_date'|'inspection_date'|'title_commitment_due_date'|'title_objection_due_date'|'financing_due_date'|'assignment_due_date'|'buyer_earnest_money_due_date'>, archived: bool, created_at: string, updated_at: string}
 * @phpstan-type DealAnalysis array{address: string, condition: 'A'|'B'|'C'|'D'|'F', arv: Estimate|null, as_is: Estimate|null, rent: Estimate|null, repairs: Repairs, best_plan: 'wholesale'|'flip'|'rental'|'wrap'|null, plans: list<PlanResult>, missing: list<string>, notes: list<string>}
 * @phpstan-type DealCreate array{description?: string|null, deal_type?: string|null, contact_id?: int|null, pipeline_id?: int|null, stage_id?: int|null, expected_close_date?: string|null, property_address?: string|null, property_city?: string|null, property_state_id?: int|null, property_zip?: string|null, arv_cents?: int|null, asking_price_cents?: int|null, repair_estimate_cents?: int|null, offer_cash_cents?: int|null, source?: string|null, probability?: int|null, priority?: 'low'|'medium'|'high'|'urgent'|null, earnest_money_due_date?: string|null, option_end_date?: string|null, inspection_date?: string|null, title_commitment_due_date?: string|null, title_objection_due_date?: string|null, financing_due_date?: string|null, assignment_due_date?: string|null, buyer_earnest_money_due_date?: string|null, dates_done?: list<'earnest_money_due_date'|'option_end_date'|'inspection_date'|'title_commitment_due_date'|'title_objection_due_date'|'financing_due_date'|'assignment_due_date'|'buyer_earnest_money_due_date'>|null, title: string, value_cents?: int}
 * @phpstan-type DealPage array{data: list<Deal>, next_cursor: string|null}
 * @phpstan-type DealQuestion array{address: string, price_cents?: int|null, repairs_cents?: int|null, arv_cents?: int|null, as_is_cents?: int|null, rent_cents?: int|null, condition?: 'A'|'B'|'C'|'D'|'F'|null, beds?: int|null, baths?: float|null, sqft?: int|null, year_built?: int|null}
 * @phpstan-type DealUpdate array{description?: string|null, deal_type?: string|null, contact_id?: int|null, pipeline_id?: int|null, stage_id?: int|null, expected_close_date?: string|null, property_address?: string|null, property_city?: string|null, property_state_id?: int|null, property_zip?: string|null, arv_cents?: int|null, asking_price_cents?: int|null, repair_estimate_cents?: int|null, offer_cash_cents?: int|null, source?: string|null, probability?: int|null, priority?: 'low'|'medium'|'high'|'urgent'|null, earnest_money_due_date?: string|null, option_end_date?: string|null, inspection_date?: string|null, title_commitment_due_date?: string|null, title_objection_due_date?: string|null, financing_due_date?: string|null, assignment_due_date?: string|null, buyer_earnest_money_due_date?: string|null, dates_done?: list<'earnest_money_due_date'|'option_end_date'|'inspection_date'|'title_commitment_due_date'|'title_objection_due_date'|'financing_due_date'|'assignment_due_date'|'buyer_earnest_money_due_date'>|null, title?: string|null, value_cents?: int|null}
 * @phpstan-type Delivery array{id: int, event_id: string, event: string, status: 'pending'|'delivered'|'failed', attempts: int, last_response: int|null, next_attempt_at: string|null, created_at: string}
 * @phpstan-type DeliveryPage array{data: list<Delivery>, next_cursor: string|null}
 * @phpstan-type Estimate array{cents: int, low_cents: int|null, high_cents: int|null, basis: 'sales'|'county'|'hud'|'investor_rule'|'sent', based_on: int|null}
 * @phpstan-type Event array{id: int, title: string, kind: string|null, description_html: string|null, format: string, starts_at: string|null, ends_at: string|null, timezone: string, market: string|null, place: string|null, address: string|null, city: string|null, state: string|null, zip: string|null, price_cents: int, has_ce_credit: bool, url: string}
 * @phpstan-type EventList array{data: list<Event>, next_cursor: string|null}
 * @phpstan-type Group array{id: int, name: string, description: string|null, contact_count: int}
 * @phpstan-type GroupAdd array{contact_ids: list<int>}
 * @phpstan-type GroupCreate array{name: string, description?: string|null}
 * @phpstan-type GroupList array{data: list<Group>, next_cursor: string|null}
 * @phpstan-type LeadList array{id: int, name: string, kind: string, status: string, contact_count: int, price_cents: int|null, can_buy: bool}
 * @phpstan-type LeadListPage array{data: list<LeadList>, next_cursor: string|null}
 * @phpstan-type Me array{app: string, mode: 'live'|'test', agent_id: int|null, permissions: list<string>, monthly_cap_cents: int, spent_this_month_cents: int}
 * @phpstan-type NewWebhook array{id: int, url: string, events: list<string>, status: 'active'|'disabled', failing_since: string|null, created_at: string, secret: string}
 * @phpstan-type Note array{id: int, contact_id: int, text: string, pinned: bool, author: string, created_at: string}
 * @phpstan-type NoteCreate array{text: string, pinned?: bool}
 * @phpstan-type NoteList array{data: list<Note>, next_cursor: string|null}
 * @phpstan-type Ping array{event_id: string}
 * @phpstan-type Pipeline array{id: int, name: string, is_default: bool, is_shared: bool, is_own_deals: bool, stages: list<Stage>}
 * @phpstan-type PipelineList array{data: list<Pipeline>, next_cursor: string|null}
 * @phpstan-type PlanResult array{plan: 'wholesale'|'flip'|'rental'|'wrap', grade: 'A'|'B'|'C'|'D'|'F'|null, profit_cents: int|null, monthly_cents: int|null, cash_needed_cents: int|null, cash_on_cash_pct: float|null, months: int|null, max_price_cents: int|null, why_not: string|null}
 * @phpstan-type Profile array{id: int, first_name: string, last_name: string, name: string, title: string, email: string, phone: string, license_number: string, bio: string, photo_url: string|null}
 * @phpstan-type PropertyRecord array{county: string, address: string, city: string|null, zip: string|null, owner_name: string|null, confidential: bool, mailing_address: string|null, mailing_city: string|null, mailing_state: string|null, mailing_zip: string|null, year_built: int|null, living_sqft: int|null, land_acres: float|null, market_value_cents: int|null, tax_year: int|null, as_of: string|null}
 * @phpstan-type Purchase array{list_id: int, requested: int, bought: int, already_yours: int, price_cents: int, cost_cents: int, contact_ids: list<int>, stopped_because: 'no_more_leads'|'wallet_empty'|null}
 * @phpstan-type RecordQuestion array{address: string, zip: string}
 * @phpstan-type Reminder array{id: int, title: string, description: string|null, remind_at: string, repeats: 'one_time'|'daily'|'weekly'|'monthly'|'yearly', completed: bool, contact_id: int|null, created_at: string}
 * @phpstan-type ReminderCreate array{title: string, remind_at: string|\DateTimeInterface, description?: string|null, contact_id?: int|null, repeats?: 'one_time'|'daily'|'weekly'|'monthly'|'yearly', email?: bool}
 * @phpstan-type ReminderPage array{data: list<Reminder>, next_cursor: string|null}
 * @phpstan-type ReminderUpdate array{title?: string|null, remind_at?: string|\DateTimeInterface|null, description?: string|null, completed?: bool|null}
 * @phpstan-type Repairs array{full_cents: int|null, rent_ready_cents: int|null, basis: 'estimate'|'sent'}
 * @phpstan-type Stage array{id: int, name: string, is_won: bool, is_lost: bool}
 * @phpstan-type Task array{id: int, title: string, description: string|null, status: 'pending'|'in_progress'|'completed', priority: 'low'|'medium'|'high'|'urgent', due_date: string|null, due_time: string|null, contact_id: int|null, completed_at: string|null, created_at: string, updated_at: string}
 * @phpstan-type TaskCreate array{description?: string|null, due_date?: string|null, due_time?: string|null, priority?: 'low'|'medium'|'high'|'urgent'|null, title: string, contact_id?: int|null}
 * @phpstan-type TaskPage array{data: list<Task>, next_cursor: string|null}
 * @phpstan-type TaskUpdate array{description?: string|null, due_date?: string|null, due_time?: string|null, priority?: 'low'|'medium'|'high'|'urgent'|null, title?: string|null, completed?: bool|null}
 * @phpstan-type Transaction array{id: int, address: string|null, kind: 'sale'|'lease'|'referral'|'retainer'|'other', status: 'open'|'closed', closed_on: string|null, shared: bool}
 * @phpstan-type TransactionPage array{data: list<Transaction>, next_cursor: string|null}
 * @phpstan-type HubWebhook array{id: int, url: string, events: list<string>, status: 'active'|'disabled', failing_since: string|null, created_at: string}
 * @phpstan-type WebhookCreate array{url: string, events: list<string>}
 * @phpstan-type WebhookList array{data: list<HubWebhook>, next_cursor: string|null}
 */
final class Types
{
    private function __construct()
    {
    }
}
