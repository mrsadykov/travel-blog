<?php

declare(strict_types=1);

namespace LeadSlaGuard\Domain\SLA\Policies;

use LeadSlaGuard\Domain\SLA\Actions\BreachAction;

final class SlaRule
{
    /**
     * @param array<int, string> $channels
     * @param array<int, string> $startOn
     * @param array<int, string> $stopOn
     * @param array<int, BreachAction> $breachActions
     */
    public function __construct(
        public readonly string $metric,
        public readonly array $channels,
        public readonly array $startOn,
        public readonly array $stopOn,
        public readonly int $targetSeconds,
        public readonly array $breachActions,
    ) {
    }

    public function supportsChannel(string $channel): bool
    {
        return in_array('*', $this->channels, true) || in_array($channel, $this->channels, true);
    }

    public function startsOn(string $eventType): bool
    {
        return in_array($eventType, $this->startOn, true);
    }

    public function stopsOn(string $eventType): bool
    {
        return in_array($eventType, $this->stopOn, true);
    }
}
