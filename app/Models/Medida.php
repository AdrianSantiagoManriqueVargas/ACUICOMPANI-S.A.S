<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Medida extends Model
{
    protected $fillable = [
        'producto_id',
        'diametro',
        'capacidad',
        'unidad_capacidad',
        'orden',
    ];

    protected function casts(): array
    {
        return [
            'diametro' => 'decimal:2',
            'capacidad' => 'decimal:2',
            'orden' => 'integer',
            'producto_id' => 'integer',
        ];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }
}