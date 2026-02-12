<?php

namespace App\Enums;

enum like_pets: string
{
    case I_like_dogs  = 'I like dogs';
    case I_like_dogs_and_cats = 'I like dogs and cats';
    case I_Like_cats = 'I Like cats';
    case No_thank_you = 'No thank you';
    case I_am_allergic = 'I am allergic';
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
