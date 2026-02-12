<?php

namespace App\Enums;

enum attachment_style: string
{
    case Secure = 'Secure';
    case Anxious = 'Anxious';
    case Avoidant = 'Avoidant';
    case Disorganized = 'Disorganized';

    public function label()
    {
        return (string) str($this->name)->replace('_', ' ');
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
