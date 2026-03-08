# Lead SLA Guard

SaaS-oriented backend skeleton for Bitrix24 lead handling SLA control.

## Problem this product solves

Sales teams lose revenue when incoming leads are processed too slowly or inconsistently.
Bitrix24 stores leads and activities, but many teams still lack:

- strict first-response SLA control,
- automatic escalations on SLA breach,
- transparent reporting on where leads are lost.

Lead SLA Guard acts as an orchestration layer:

1. receives lead/channel events from Bitrix24 webhooks,
2. starts and stops SLA timers by policy,
3. triggers actions on breach (notify, reassign, create task),
4. records an audit trail for analytics.

## Current repository status

This is a **step-1 project scaffold** with:

- domain model for SLA policies and timers,
- core SLA engine,
- action execution abstraction,
- Bitrix24 client abstraction,
- implementation roadmap docs.

The environment here does not include PHP/Composer runtime, so this commit focuses on a clean, portable architecture and starter code that can be run in your dedicated repo environment.

## Suggested stack

- PHP 8.3+
- Laravel 11/12
- PostgreSQL
- Redis queues
- Horizon (optional)

## Quick project structure

```text
lead-sla-guard/
  config/
  docs/
  examples/
  src/
    Application/
    Domain/
    Infrastructure/
```

## Next implementation step

See:

- `docs/ROADMAP_14_DAYS.md`
- `docs/ARCHITECTURE.md`
- `examples/demo_sla_flow.php`

