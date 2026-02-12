<?php

namespace App\Enums;

enum political_views: string
{
    case Sovereign = 'Sovereign';
    case Libertarian = 'Libertarian';
    case Democratic = 'Democratic';
    case Republican = 'Republican';
    case Independent = 'Independent';
    case Conservative = 'Conservative';
    case Moderate = 'Moderate';
    case Progressive = 'Progressive';
    case Liberal = 'Liberal';
    case Nonconformist = 'Nonconformist';
    case Not_political = 'Not political';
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
