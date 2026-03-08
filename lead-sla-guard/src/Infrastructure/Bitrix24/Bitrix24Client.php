<?php

declare(strict_types=1);

namespace LeadSlaGuard\Infrastructure\Bitrix24;

final class Bitrix24Client
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly string $accessToken,
    ) {
    }

    /**
     * Placeholder transport call.
     * Replace with Laravel HTTP client + retry/backoff middleware.
     *
     * @param array<string, mixed> $payload
     */
    public function call(string $method, array $payload): array
    {
        return [
            'ok' => true,
            'method' => $method,
            'payload' => $payload,
            'sent_to' => $this->baseUrl,
            'token_stub' => substr($this->accessToken, 0, 6) . '***',
        ];
    }

    public function addLeadTimelineComment(int $leadId, string $message): array
    {
        return $this->call('crm.timeline.comment.add', [
            'entityType' => 'lead',
            'entityId' => $leadId,
            'comment' => $message,
        ]);
    }

    public function updateLeadAssignee(int $leadId, int $managerId): array
    {
        return $this->call('crm.lead.update', [
            'id' => $leadId,
            'fields' => ['ASSIGNED_BY_ID' => $managerId],
        ]);
    }

    public function createTaskForLead(int $leadId, string $title, int $responsibleId): array
    {
        return $this->call('tasks.task.add', [
            'fields' => [
                'TITLE' => $title,
                'RESPONSIBLE_ID' => $responsibleId,
                'DESCRIPTION' => sprintf('Lead #%d requires follow-up due to SLA breach.', $leadId),
            ],
        ]);
    }
}
