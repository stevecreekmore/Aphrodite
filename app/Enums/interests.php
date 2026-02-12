<?php

namespace App\Enums;

enum interests: string
{
    case Art = 'Art';
    case Books = 'Books';
    case Fashion = 'Fashion';
    case Food = 'Food';
    case Games = 'Games';
    case Movies = 'Movies';
    case Music = 'Music';
    case Sports = 'Sports';
    case Travel = 'Travel';
    case Running = 'Running';
    case Yoga = 'Yoga';
    case Meditation = 'Meditation';
    case Reading = 'Reading';
    case Writing = 'Writing';
    case Photography = 'Photography';
    case Dancing = 'Dancing';
    case Singing = 'Singing';
    case Cooking = 'Cooking';
    case Gardening = 'Gardening';
    case Painting = 'Painting';
    case Drawing = 'Drawing';
    case Acting = 'Acting';

    public function label()
    {
        return (string) str($this->name)->replace('_', ' ');
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
