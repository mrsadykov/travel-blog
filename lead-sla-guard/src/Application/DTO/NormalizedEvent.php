<?php

declare(strict_types=1);

namespace LeadSlaGuard\Application\DTO;

use DateTimeImmutable;

final class NormalizedEvent
{
    public function __construct(
        public readonly string $tenantId,
        public readonly int $leadId,
        public readonly string $eventId,
        public readonly string $eventType,
        public readonly string $channel,
        public readonly ?int $managerId,
        public readonly DateTimeImmutable $occurredAt,
        public readonly array $payload = [],
    ) {
    }
}
