<?php

declare(strict_types=1);

namespace LeadSlaGuard\Domain\SLA\Entities;

use DateTimeImmutable;
use LeadSlaGuard\Domain\SLA\Actions\BreachAction;

final class SlaTimer
{
    private ?DateTimeImmutable $resolvedAt = null;
    private ?string $resolution = null;

    /**
     * @param array<int, BreachAction> $breachActions
     */
    public function __construct(
        public readonly string $metric,
        public readonly DateTimeImmutable $startedAt,
        public readonly DateTimeImmutable $dueAt,
        public readonly array $breachActions = [],
    ) {
    }

    public function isOpen(): bool
    {
        return $this->resolvedAt === null;
    }

    public function resolve(DateTimeImmutable $at, string $resolution): void
    {
        if (!$this->isOpen()) {
            return;
        }

        $this->resolvedAt = $at;
        $this->resolution = $resolution;
    }

    public function isBreachedAt(DateTimeImmutable $at): bool
    {
        return $this->isOpen() && $at > $this->dueAt;
    }

    public function resolvedAt(): ?DateTimeImmutable
    {
        return $this->resolvedAt;
    }

    public function resolution(): ?string
    {
        return $this->resolution;
    }
}
