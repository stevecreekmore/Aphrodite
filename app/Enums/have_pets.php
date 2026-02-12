<?php

namespace App\Enums;

enum have_pets: string
{
    case I_have_a_dog = 'I have a dog';
    case I_have_dogs = 'I have dogs';
    case I_hava_a_cat = 'I hava a cat';
    case I_have_cats = 'I have cats';
    case I_have_both = 'I have both';
    case I_have_none = 'I have none';
    case I_have_a_horse = 'I have a horse';
    case I_have_horses = 'I have horses';
    case I_have_fish = 'I have fish';
    case I_have_an_exotic_pet = 'I have an exotic pet';

    public function label()
    {
        return (string) str($this->name)->replace('_', ' ');
    }
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
