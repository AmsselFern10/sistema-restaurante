<?php

namespace App\Repositories;

use App\Models\Mesa;
use App\Repositories\BaseRepository;

class MesaRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'nombre',
        'capacidad',
        'area',
        'estado',
        'notas'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return Mesa::class;
    }
}
