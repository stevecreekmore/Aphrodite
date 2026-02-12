<?php

namespace App\Exceptions;

use App\Enums\SubscriptionPlan;
use RuntimeException;

class TokenQuotaExceededException extends RuntimeException
{
    public function __construct(
        public readonly SubscriptionPlan $plan,
        public readonly int $currentUsage,
        public readonly int $limit,
    ) {
        parent::__construct(
            "Token quota exceeded. Plan: {$plan->label()}, Usage: {$currentUsage}/{$limit} tokens."
        );
    }
}
