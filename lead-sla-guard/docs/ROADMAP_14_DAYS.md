# Roadmap for first 14 days

## Goal of sprint-0

Ship first installable MVP slice:

- one Bitrix24 portal,
- first-response SLA,
- breach notifications,
- basic dashboard data model.

## Day-by-day plan

### Day 1

- Create repository and CI baseline.
- Configure coding style and static analysis.
- Add environment secrets template.

### Day 2

- Implement webhook endpoint contract.
- Add signature validation and idempotency check.
- Save raw events for audit.

### Day 3

- Build event normalizer for:
  - lead created,
  - incoming message,
  - outgoing message,
  - call events.

### Day 4

- Persist lead state and timers in DB.
- Add migrations for `lead_states`, `sla_timers`.

### Day 5

- Integrate current SLA domain engine with persistence.
- Add application service for event processing pipeline.

### Day 6

- Queue delayed deadline check jobs.
- Add retry and dead-letter queue policy.

### Day 7

- Implement breach action execution:
  - timeline comment,
  - task creation.

### Day 8

- Add manager/head escalation matrix.
- Add working-hours aware SLA calculation.

### Day 9

- Build minimal admin UI for policy editing.
- Fields: metric, channel, start event, stop event, target, actions.

### Day 10

- Add analytics events for:
  - timer_opened,
  - timer_resolved,
  - timer_breached.

### Day 11

- Create first dashboard endpoint:
  - SLA compliance,
  - average first response,
  - breaches by manager.

### Day 12

- Add integration tests with mock Bitrix24 adapter.
- Verify idempotency and retry behavior.

### Day 13

- Pilot-ready hardening:
  - structured logs,
  - correlation ids,
  - timeout and fallback paths.

### Day 14

- Prepare onboarding checklist for first design partner.
- Publish v0.1 release notes and KPI baseline template.

## Success criteria for 14 days

- 95%+ webhook events processed without manual intervention.
- duplicate event protection confirmed.
- first-response SLA breach actions executed automatically.
- dashboard shows daily SLA compliance for at least one pilot account.

