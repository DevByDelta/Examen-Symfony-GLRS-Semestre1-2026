<?php

namespace App\Enum;

enum Specialite: string
{
    case GENERALISTE = 'generaliste';
    case OPHTALMOLOGUE = 'ophtalmologue';
    case CARDIOLOGUE = 'cardiologue';
    case DERMATOLOGUE = 'dermatologue';
    case PEDIATRE = 'pediatre';

    public function getLabel(): string
    {
        return match($this) {
            self::GENERALISTE => 'Généraliste',
            self:: OPHTALMOLOGUE => 'Ophtalmologue',
            self::CARDIOLOGUE => 'Cardiologue',
            self::DERMATOLOGUE => 'Dermatologue',
            self::PEDIATRE => 'Pédiatre',
        };
    }
}