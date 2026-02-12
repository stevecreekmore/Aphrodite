<?php

namespace App\Enums;

enum education: string
{
    case High_School  = 'High school';
    case Trade_School = 'Trade school';
    case Some_College = 'Some college';
    case Associates = 'Associates';
    case Bachelors = 'Bachelors';
    case Graduate = 'Graduate';
    case PhD = 'Phd';
    case Student = 'Student';
    case Other = 'Other';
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
