<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Medida extends Model
{
    protected $fillable = [
        'producto_id',
        'diametro',
        'capacidad',
        'unidad_capacidad',
        'orden',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }
}