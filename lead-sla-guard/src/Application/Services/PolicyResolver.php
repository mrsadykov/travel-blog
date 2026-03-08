<?php

declare(strict_types=1);

namespace LeadSlaGuard\Application\Services;

use LeadSlaGuard\Domain\SLA\Policies\SlaPolicy;

final class PolicyResolver
{
    /**
     * @param array<string, mixed> $config
     */
    public function resolveForTenant(string $tenantId, array $config): SlaPolicy
    {
        // Step-1 behavior: tenant-specific selection can be added later.
        $rawRules = $config['policies']['default'] ?? [];

        return SlaPolicy::fromArray($rawRules);
    }
}
