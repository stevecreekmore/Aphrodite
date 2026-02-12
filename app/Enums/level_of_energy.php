<?php
namespace App\Enums;

enum level_of_energy: string
{
    case Hyper  = 'Hyper';
    case Energetic  = 'Energetic';
    case Average  = 'Average';
    case Mellow = 'Mellow';
    case Low = 'Low';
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
