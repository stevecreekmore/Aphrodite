<?php

namespace App\Enums;

enum frequency_of_exercise: string
{
    case Exercise_fanatic  = 'Exercise fanatic';
    case Daily  = 'Daily';
    case Weekly  = 'Weekly';
    case One_to_two_times_a_week = 'One to two times a week';
    case Three_to_four_times_a_week = 'Three to four times a week';
    case Never = 'Never';


    public function label()
    {
        return (string) str($this->name)->replace('_', ' ');
    }
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
