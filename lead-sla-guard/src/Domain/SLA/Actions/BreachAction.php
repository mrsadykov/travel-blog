<?php

declare(strict_types=1);

namespace LeadSlaGuard\Domain\SLA\Actions;

final class BreachAction
{
    public function __construct(
        public readonly string $type,
        public readonly array $params = [],
    ) {
    }

    public static function fromArray(array $raw): self
    {
        $type = (string) ($raw['type'] ?? 'unknown');
        unset($raw['type']);

        return new self($type, $raw);
    }
}
