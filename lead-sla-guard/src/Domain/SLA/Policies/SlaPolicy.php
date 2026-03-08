<?php

declare(strict_types=1);

namespace LeadSlaGuard\Domain\SLA\Policies;

use LeadSlaGuard\Domain\SLA\Actions\BreachAction;

final class SlaPolicy
{
    /** @var array<int, SlaRule> */
    private array $rules = [];

    /**
     * @param array<int, SlaRule> $rules
     */
    public function __construct(array $rules)
    {
        $this->rules = $rules;
    }

    /**
     * @param array<int, array<string, mixed>> $rawRules
     */
    public static function fromArray(array $rawRules): self
    {
        $rules = array_map(static function (array $rule): SlaRule {
            $actions = array_map(
                static fn (array $rawAction): BreachAction => BreachAction::fromArray($rawAction),
                $rule['breach_actions'] ?? [],
            );

            return new SlaRule(
                metric: (string) $rule['metric'],
                channels: array_values($rule['channels'] ?? ['*']),
                startOn: array_values($rule['start_on'] ?? []),
                stopOn: array_values($rule['stop_on'] ?? []),
                targetSeconds: (int) $rule['target_seconds'],
                breachActions: $actions,
            );
        }, $rawRules);

        return new self($rules);
    }

    /**
     * @return array<int, SlaRule>
     */
    public function rules(): array
    {
        return $this->rules;
    }
}
