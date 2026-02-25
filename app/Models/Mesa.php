<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mesa extends Model
{
    public $table = 'mesas';

    public $fillable = [
        'nombre',
        'capacidad',
        'area',
        'estado',
        'notas'
    ];

    protected $casts = [
        'nombre' => 'string',
        'area' => 'string',
        'estado' => 'string',
        'notas' => 'string'
    ];

    public static array $rules = [
        'nombre' => 'required|string|max:255',
        'capacidad' => 'required',
        'area' => 'nullable|string|max:255',
        'estado' => 'required|string|max:255',
        'notas' => 'nullable|string|max:255',
        'created_at' => 'nullable',
        'updated_at' => 'nullable'
    ];

    public function ordenes(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(\App\Models\Ordene::class, 'mesa_id');
    }
}
