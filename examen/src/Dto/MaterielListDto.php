<?php

namespace App\Dto;

use App\Enum\TypeMateriel;

final readonly class MaterielListDto
{
    public function __construct(
        public int $id,
        public string $nom,
        public TypeMateriel $type,
        public int $quantiteDisponible,
        public int $quantiteTotale,
    ) {
    }
}