<?php

namespace App\Enums;

enum have_children: string
{
    case I_have_no_children  = 'I have no children';
    case I_have_one_child = 'I have one child';
    case I_have_two_children = 'I have two children';
    case I_have_more_than_two = 'I have more than two';
    case My_children_are_grown = 'My children are grown';
    case Other = 'Other';

    public function label()
    {
        return (string) str($this->name)->replace('_', ' ');
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
