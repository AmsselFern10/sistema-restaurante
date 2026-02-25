<?php

namespace App\Repositories;

use App\Models\DetalleOrden;
use App\Repositories\BaseRepository;

class DetalleOrdenRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'orden_id',
        'menu_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'notas_especificas'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return DetalleOrden::class;
    }
}
