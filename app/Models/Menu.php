<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    public $table = 'menus';

    public $fillable = [
        'nombre_producto',
        'precio',
        'categoria',
        'descripcion',
        'notas',
        'imagen_url',
        'activo'
    ];

    protected $casts = [
        'nombre_producto' => 'string',
        'precio' => 'decimal:2',
        'categoria' => 'string',
        'descripcion' => 'string',
        'notas' => 'string',
        'imagen_url' => 'string',
        'activo' => 'boolean'
    ];

    public static array $rules = [
        'nombre_producto' => 'required|string|max:255',
        'precio' => 'required|numeric',
        'categoria' => 'nullable|string|max:255',
        'descripcion' => 'nullable|string|max:65535',
        'notas' => 'nullable|string|max:65535',
        'imagen_url' => 'nullable|string|max:255',
        'activo' => 'required|boolean',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

    public function detalleOrdens(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\DetalleOrden::class, 'menu_id');
    }

    public function modificadores(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Modificadore::class, 'menu_id');
    }
}
