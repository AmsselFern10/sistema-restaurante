<?php

namespace App\Repositories;

use App\Models\Menu;
use App\Repositories\BaseRepository;

class MenuRepository extends BaseRepository
{
    protected $fieldSearchable = [
        'nombre_producto',
        'precio',
        'categoria',
        'descripcion',
        'notas',
        'imagen_url',
        'activo'
    ];

    public function getFieldsSearchable(): array
    {
        return $this->fieldSearchable;
    }

    public function model(): string
    {
        return Menu::class;
    }
}
