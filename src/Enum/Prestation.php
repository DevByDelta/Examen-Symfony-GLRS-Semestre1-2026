<?php

namespace App\Enum;

enum Prestation:  string
{
    case ANALYSE = 'analyse';
    case ECHOGRAPHIE = 'echographie';
    case RADIOGRAPHIE = 'radiographie';
    case IRM = 'irm';
    case SCANNER = 'scanner';

    public function getLabel(): string
    {
        return match($this) {
            self::ANALYSE => 'Analyse',
            self::ECHOGRAPHIE => 'Échographie',
            self::RADIOGRAPHIE => 'Radiographie',
            self::IRM => 'IRM',
            self:: SCANNER => 'Scanner',
        };
    }
}