<?php

namespace App\Enums;

enum enviromentality: string
{
    case Dark_green_Eco_Savvy = 'Dark green eco savvy';
    case Medium_Green_Mostly_Green = 'Medium green mostly green';
    case Light_Green_Minimal = 'Light green minimal';
    case Not_green = 'Not green';
    case Prefer_not_to_say = 'Prefer not to say';

    public function label()
    {
        return (string) str($this->name)->replace('_', ' ');
    }
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
