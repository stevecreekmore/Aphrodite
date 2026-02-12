<?php

namespace App\Enums;

enum SubscriptionPlan: string
{
    case Free = 'free';
    case Basic = 'basic';
    case Premium = 'premium';
    case Unlimited = 'unlimited';

    /**
     * The maximum number of total tokens (prompt + completion) allowed per billing period.
     */
    public function monthlyTokenLimit(): int
    {
        return match ($this) {
            self::Free => 10_000,
            self::Basic => 500_000,
            self::Premium => 2_000_000,
            self::Unlimited => PHP_INT_MAX,
        };
    }

    public function label(): string
    {
        return $this->name;
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
