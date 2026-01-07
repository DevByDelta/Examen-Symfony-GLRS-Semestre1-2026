<?php

namespace App\Enum;

enum TypeDemande:  string
{
    case CONSULTATION = 'consultation';
    case PRESTATION = 'prestation';

    public function getLabel(): string
    {
        return match($this) {
            self::CONSULTATION => 'Consultation',
            self:: PRESTATION => 'Prestation',
        };
    }
}