<?php

namespace App\Repositories;

use App\Models\Modificador;
use App\Repositories\BaseRepository;

class ModificadorRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'menu_id',
        'nombre',
        'precio_adicional',
        'activo'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return Modificador::class;
    }
}
