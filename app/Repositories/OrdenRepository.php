<?php

namespace App\Repositories;

use App\Models\Orden;
use App\Repositories\BaseRepository;

class OrdenRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'codigo',
        'mesa_id',
        'user_id',
        'subtotal',
        'descuento',
        'propina',
        'total',
        'cliente_nombre',
        'cliente_telefono',
        'metodo_pago',
        'estado_pago',
        'notas'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return Orden::class;
    }
}
