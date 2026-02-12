<?php

namespace App\Enums;

enum want_children: string
{
    case I_would_like_to_have_kids  = 'I would like to have kids';
    case I_am_open_to_adopting = 'I am open to adopting';
    case I_do_not_want_kids = 'I do not want kids';
    case Yours_are_welcome = 'Yours are welcome';
    case It_depends = 'It depends';
    case Not_sure = 'Not sure';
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
