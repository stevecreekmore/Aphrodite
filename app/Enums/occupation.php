<?php

namespace App\Enums;

enum occupation: string
{
    case Executive  = 'Executive';
    case Management = 'Management';
    case Professional = 'Professional';
    case Sales = 'Sales';
    case Student = 'Student';
    case Retired = 'Retired';
    case Science = 'Science';
    case Technology = 'Technology';
    case Medical = 'Medical';
    case Arts = 'Arts';
    case Education = 'Education';
    case Labor = 'Labor';
    case Law = 'Law';
    case Military = 'Military';
    case Entrepreneur = 'Entrepreneur';
    case Finance = 'Finance';
    case Hospitality = 'Hospitality';
    case Marketing = 'Marketing';
    case Real_Estate = 'Real_estate';
    case Construction = 'Construction';
    case Transportation = 'Transportation';
    case Agriculture = 'Agriculture';
    case Manufacturing = 'Manufacturing';
    case Retail = 'Retail';
    case Consulting = 'Consulting';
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
