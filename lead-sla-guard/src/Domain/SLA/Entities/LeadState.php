<?php

declare(strict_types=1);

namespace LeadSlaGuard\Domain\SLA\Entities;

final class LeadState
{
    /** @var array<string, SlaTimer> */
    private array $timers = [];

    public function __construct(
        public readonly string $tenantId,
        public readonly int $leadId,
    ) {
    }

    public function openTimer(SlaTimer $timer): void
    {
        $existing = $this->timers[$timer->metric] ?? null;
        if ($existing !== null && $existing->isOpen()) {
            return;
        }

        $this->timers[$timer->metric] = $timer;
    }

    public function timerFor(string $metric): ?SlaTimer
    {
        return $this->timers[$metric] ?? null;
    }

    public function resolveTimer(string $metric, \DateTimeImmutable $at, string $resolution): void
    {
        $timer = $this->timerFor($metric);
        if ($timer === null) {
            return;
        }

        $timer->resolve($at, $resolution);
    }

    /**
     * @return array<string, SlaTimer>
     */
    public function timers(): array
    {
        return $this->timers;
    }
}
