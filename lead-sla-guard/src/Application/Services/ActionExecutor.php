<?php

declare(strict_types=1);

namespace LeadSlaGuard\Application\Services;

use LeadSlaGuard\Domain\SLA\Actions\BreachAction;
use LeadSlaGuard\Domain\SLA\Entities\SlaTimer;
use LeadSlaGuard\Infrastructure\Bitrix24\Bitrix24Client;

final class ActionExecutor
{
    public function __construct(private readonly Bitrix24Client $bitrix24Client)
    {
    }

    /**
     * @param array<int, BreachAction> $actions
     * @return array<int, array<string, mixed>>
     */
    public function execute(int $leadId, ?int $managerId, SlaTimer $timer, array $actions): array
    {
        $results = [];
        $ownerId = $managerId ?? 1;

        foreach ($actions as $action) {
            $results[] = match ($action->type) {
                'notify_manager' => $this->bitrix24Client->addLeadTimelineComment(
                    $leadId,
                    sprintf('SLA breached for metric "%s".', $timer->metric),
                ),
                'notify_head' => $this->bitrix24Client->addLeadTimelineComment(
                    $leadId,
                    'SLA breach escalated to sales head.',
                ),
                'create_task' => $this->bitrix24Client->createTaskForLead(
                    $leadId,
                    sprintf('SLA breach: %s', $timer->metric),
                    $ownerId,
                ),
                default => [
                    'ok' => false,
                    'unknown_action' => $action->type,
                    'params' => $action->params,
                ],
            };
        }

        return $results;
    }
}
