<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reloj extends Model
{
    protected $table = 'relojes';

    protected $fillable = [
        'nombre',
        'sku',
        'marca',
        'precio_cop',
        'stock',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'precio_cop' => 'decimal:2',
            'stock' => 'integer',
            'activo' => 'boolean',
        ];
    }
}
