<?php

namespace App\Enums;

enum hair_color: string
{
    case Brown = 'Brown';
    case Auburn = 'Auburn';
    case Dark_brown = 'Dark brown';
    case Light_brown = 'Light brown';
    case Chestnut = 'Chestnut';
    case Blonde = 'Blonde';
    case Dirty_blonde = 'Dirty blonde';
    case Strawberry_blonde = 'Strawberry blonde';
    case Light_red = 'Light red';
    case Dark_red = 'Dark red';
    case Ginger = 'Ginger';
    case Black = 'Black';
    case Salt_and_pepper = 'Salt and pepper';
    case Gray = 'Gray';
    case White = 'White';
    case Multicolored = 'Multicolored';
    case No_hair = 'No hair';

    public function label()
    {
        return (string) str($this->name)->replace('_', ' ');
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
