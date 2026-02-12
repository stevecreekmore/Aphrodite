<?php

namespace App\Enums;

enum eye_color: string
{
    case Brown = 'Brown';
    case Blue = 'Blue';
    case Green = 'Green';
    case Hazel = 'Hazel';
    case Gray = 'Gray';
    case Amber = 'Amber';

    public function label()
    {
        return (string) str($this->name)->replace('_', ' ');
    }
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
