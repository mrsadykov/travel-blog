<?php

declare(strict_types=1);

namespace LeadSlaGuard\Domain\SLA\Engine;

use LeadSlaGuard\Application\DTO\NormalizedEvent;
use LeadSlaGuard\Domain\SLA\Entities\LeadState;
use LeadSlaGuard\Domain\SLA\Entities\SlaTimer;
use LeadSlaGuard\Domain\SLA\Policies\SlaPolicy;

final class SlaEngine
{
    public function apply(LeadState $state, NormalizedEvent $event, SlaPolicy $policy): EngineTransition
    {
        $transition = new EngineTransition();

        foreach ($policy->rules() as $rule) {
            if (!$rule->supportsChannel($event->channel)) {
                continue;
            }

            if ($rule->startsOn($event->eventType)) {
                $timer = new SlaTimer(
                    metric: $rule->metric,
                    startedAt: $event->occurredAt,
                    dueAt: $event->occurredAt->modify(sprintf('+%d seconds', $rule->targetSeconds)),
                    breachActions: $rule->breachActions,
                );
                $state->openTimer($timer);

                // Preserve final state reference for downstream queue scheduling.
                $opened = $state->timerFor($rule->metric);
                if ($opened !== null && $opened->isOpen()) {
                    $transition->addOpened($opened);
                }
            }

            if ($rule->stopsOn($event->eventType)) {
                $state->resolveTimer($rule->metric, $event->occurredAt, 'on_time');
                $resolved = $state->timerFor($rule->metric);
                if ($resolved !== null && !$resolved->isOpen()) {
                    $transition->addResolved($resolved);
                }
            }
        }

        return $transition;
    }

    public function checkBreaches(LeadState $state, \DateTimeImmutable $at): EngineTransition
    {
        $transition = new EngineTransition();

        foreach ($state->timers() as $timer) {
            if (!$timer->isBreachedAt($at)) {
                continue;
            }

            $timer->resolve($at, 'breached');
            $transition->addBreach($timer, $timer->breachActions);
        }

        return $transition;
    }
}
