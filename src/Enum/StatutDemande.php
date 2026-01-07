<?php

namespace App\Enum;

enum StatutDemande: string
{
    case EN_ATTENTE = 'en_attente';
    case VALIDEE = 'validee';
    case REFUSEE = 'refusee';
    case ANNULEE = 'annulee';

    public function getLabel(): string
    {
        return match($this) {
            self::EN_ATTENTE => 'En attente',
            self:: VALIDEE => 'Validée',
            self::REFUSEE => 'Refusée',
            self::ANNULEE => 'Annulée',
        };
    }
}