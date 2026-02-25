<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Modificador extends Model
{
    public $table = 'modificadores';

    public $fillable = [
        'menu_id',
        'nombre',
        'precio_adicional',
        'activo'
    ];

    protected $casts = [
        'nombre' => 'string',
        'precio_adicional' => 'decimal:2',
        'activo' => 'boolean'
    ];

    public static array $rules = [
        'menu_id' => 'required',
        'nombre' => 'required|string|max:255',
        'precio_adicional' => 'required|numeric',
        'activo' => 'required|boolean',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

    public function menu(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Menu::class, 'menu_id');
    }

    public function detalleOrdenModificadores(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\DetalleOrdenModificadore::class, 'modificador_id');
    }
}
