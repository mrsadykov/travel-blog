<?php

declare(strict_types=1);

namespace LeadSlaGuard\Domain\SLA\Engine;

use LeadSlaGuard\Domain\SLA\Actions\BreachAction;
use LeadSlaGuard\Domain\SLA\Entities\SlaTimer;

final class EngineTransition
{
    /** @var array<int, SlaTimer> */
    public array $openedTimers = [];

    /** @var array<int, SlaTimer> */
    public array $resolvedTimers = [];

    /** @var array<int, array{timer: SlaTimer, actions: array<int, BreachAction>}> */
    public array $breaches = [];

    public function addOpened(SlaTimer $timer): void
    {
        $this->openedTimers[] = $timer;
    }

    public function addResolved(SlaTimer $timer): void
    {
        $this->resolvedTimers[] = $timer;
    }

    /**
     * @param array<int, BreachAction> $actions
     */
    public function addBreach(SlaTimer $timer, array $actions): void
    {
        $this->breaches[] = ['timer' => $timer, 'actions' => $actions];
    }
}
