# Architecture (Step 1)

## Core principle

Separate reusable SLA domain logic from transport/integration details.

## Layers

### 1) Domain

`src/Domain/SLA`

- `SlaPolicy`, `SlaRule`: business rules.
- `LeadState`, `SlaTimer`: aggregate and entities.
- `SlaEngine`: deterministic transition logic for:
  - timer open,
  - timer resolve,
  - breach detection.

Domain layer has no Bitrix24, DB, or HTTP coupling.

### 2) Application

`src/Application`

- `PolicyResolver`: select policy for tenant.
- `ActionExecutor`: execute actions for detected breach.
- DTOs for normalized events.

### 3) Infrastructure

`src/Infrastructure/Bitrix24`

- Bitrix24 API adapter methods:
  - add timeline comment,
  - update assignee,
  - create task.

In Laravel implementation, this should use:

- `Http::retry(...)`
- request correlation id
- API rate-limit guards
- structured logging

## Runtime flow

1. Webhook received from Bitrix24.
2. Event normalized to `NormalizedEvent`.
3. `SlaEngine::apply(...)` starts/stops timers.
4. Delayed job checks deadline.
5. `SlaEngine::checkBreaches(...)` marks breaches.
6. `ActionExecutor` applies configured actions.
7. Analytics event stored for reporting.

## Multi-tenant strategy

- `tenant_id` on all operational tables.
- isolate policies per tenant.
- isolate queue routing by tenant if needed at scale.

## Persistence tables (planned)

- `tenants`
- `integrations` (oauth/webhook tokens)
- `sla_policies`
- `lead_states`
- `sla_timers`
- `sla_breaches`
- `actions_log`
- `raw_events`

