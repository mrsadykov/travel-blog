<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Application/DTO/NormalizedEvent.php';
require_once __DIR__ . '/../src/Domain/SLA/Actions/BreachAction.php';
require_once __DIR__ . '/../src/Domain/SLA/Entities/SlaTimer.php';
require_once __DIR__ . '/../src/Domain/SLA/Entities/LeadState.php';
require_once __DIR__ . '/../src/Domain/SLA/Policies/SlaRule.php';
require_once __DIR__ . '/../src/Domain/SLA/Policies/SlaPolicy.php';
require_once __DIR__ . '/../src/Domain/SLA/Engine/EngineTransition.php';
require_once __DIR__ . '/../src/Domain/SLA/Engine/SlaEngine.php';
require_once __DIR__ . '/../src/Application/Services/PolicyResolver.php';
require_once __DIR__ . '/../src/Infrastructure/Bitrix24/Bitrix24Client.php';
require_once __DIR__ . '/../src/Application/Services/ActionExecutor.php';

use LeadSlaGuard\Application\DTO\NormalizedEvent;
use LeadSlaGuard\Application\Services\ActionExecutor;
use LeadSlaGuard\Application\Services\PolicyResolver;
use LeadSlaGuard\Domain\SLA\Engine\SlaEngine;
use LeadSlaGuard\Domain\SLA\Entities\LeadState;
use LeadSlaGuard\Infrastructure\Bitrix24\Bitrix24Client;

$config = require __DIR__ . '/../config/sla.php';

$resolver = new PolicyResolver();
$policy = $resolver->resolveForTenant('tenant-1', $config);

$state = new LeadState('tenant-1', 1001);
$engine = new SlaEngine();

$createdEvent = new NormalizedEvent(
    tenantId: 'tenant-1',
    leadId: 1001,
    eventId: 'evt-1',
    eventType: 'lead.created',
    channel: 'whatsapp',
    managerId: 34,
    occurredAt: new DateTimeImmutable('2026-03-07 10:00:00'),
);

$transition1 = $engine->apply($state, $createdEvent, $policy);
echo 'Opened timers: ' . count($transition1->openedTimers) . PHP_EOL;

$breachAt = new DateTimeImmutable('2026-03-07 10:15:01');
$transition2 = $engine->checkBreaches($state, $breachAt);
echo 'Breaches found: ' . count($transition2->breaches) . PHP_EOL;

$executor = new ActionExecutor(new Bitrix24Client('https://example.bitrix24.ru/rest', 'token'));
foreach ($transition2->breaches as $breach) {
    $timer = $breach['timer'];
    $results = $executor->execute($createdEvent->leadId, $createdEvent->managerId, $timer, $breach['actions']);
    echo sprintf('Actions for metric %s: %d', $timer->metric, count($results)) . PHP_EOL;
}
