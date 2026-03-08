<?php

declare(strict_types=1);

namespace LeadSlaGuard\Domain\SLA\ValueObjects;

final class SlaMetric
{
    public const FIRST_RESPONSE = 'first_response';
    public const QUALIFICATION = 'qualification';
    public const FOLLOW_UP = 'follow_up';
}
