<?php

namespace App\Enums;

enum willing_to_relocate: string
{
    case Yes  = 'Yes';
    case No  = 'No';
    case Maybe  = 'Maybe';

    public function label()
    {
        return (string) str($this->name)->replace('_', ' ');
    }
    public static function labels(): array
    {
        return array_map(fn($case) => $case->label(), self::cases());
    }
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
