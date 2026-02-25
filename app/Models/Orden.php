<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Orden extends Model
{
    public $table = 'ordenes';

    public $fillable = [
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

    protected $casts = [
        'codigo' => 'string',
        'subtotal' => 'decimal:2',
        'descuento' => 'decimal:2',
        'propina' => 'decimal:2',
        'total' => 'decimal:2',
        'cliente_nombre' => 'string',
        'cliente_telefono' => 'string',
        'metodo_pago' => 'string',
        'estado_pago' => 'string',
        'notas' => 'string'
    ];

    public static array $rules = [
        'codigo' => 'required|string|max:255',
        'mesa_id' => 'nullable',
        'user_id' => 'required',
        'subtotal' => 'required|numeric',
        'descuento' => 'required|numeric',
        'propina' => 'required|numeric',
        'total' => 'required|numeric',
        'cliente_nombre' => 'nullable|string|max:255',
        'cliente_telefono' => 'nullable|string|max:255',
        'metodo_pago' => 'nullable|string|max:20',
        'estado_pago' => 'required|string|max:20',
        'notas' => 'nullable|string|max:65535',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

    public function mesa(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\Mesa::class, 'mesa_id');
    }

    public function user(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(\App\Models\User::class, 'user_id');
    }

    public function detalleOrdens(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\DetalleOrden::class, 'orden_id');
    }
}
