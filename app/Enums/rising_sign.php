<?php

namespace App\Enums;

enum rising_sign: string
{
    case Aries = 'Aries';
    case Taurus = 'Taurus';
    case Gemini = 'Gemini';
    case Cancer = 'Cancer';
    case Leo = 'Leo';
    case Virgo = 'Virgo';
    case Libra = 'Libra';
    case Scorpio = 'Scorpio';
    case Sagittarius = 'Sagittarius';
    case Capricorn = 'Capricorn';
    case Aquarius = 'Aquarius';
    case Pisces = 'Pisces';
    case Unknown = 'Unknown';
    case Do_not_believe = 'Do not believe';

    public function label()
    {
        return (string) str($this->name)->replace('_', ' ');
    }
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
