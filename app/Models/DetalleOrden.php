<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetalleOrden extends Model
{
    public $table = 'detalle_orden';

    public $fillable = [
        'orden_id',
        'menu_id',
        'cantidad',
        'precio_unitario',
        'subtotal',
        'notas_especificas'
    ];

    protected $casts = [
        'precio_unitario' => 'decimal:2',
        'subtotal' => 'decimal:2',
        'notas_especificas' => 'string'
    ];

    public static array $rules = [
        'orden_id' => 'required',
        'menu_id' => 'required',
        'cantidad' => 'required',
        'precio_unitario' => 'required|numeric',
        'subtotal' => 'required|numeric',
        'notas_especificas' => 'nullable|string|max:65535',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

    public function orden(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Ordene::class, 'orden_id');
    }

    public function menu(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Menu::class, 'menu_id');
    }

    public function detalleOrdenModificadores(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\DetalleOrdenModificadore::class, 'detalle_orden_id');
    }
}
