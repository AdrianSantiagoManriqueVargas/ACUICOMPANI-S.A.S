<?php

namespace App\Models;

use App\Services\ImagenService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $fillable = [
        'categoria_id',
        'nombre',
        'slug',
        'descripcion',
        'imagen',
        'orden',
        'activo',
        'subcategoria_id',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'orden' => 'integer',
            'categoria_id' => 'integer',
            'subcategoria_id' => 'integer',
        ];
    }

    /**
     * Limpieza automática de imagen física al eliminar un producto.
     */
    protected static function booted(): void
    {
        static::deleting(function (Producto $producto) {
            app(ImagenService::class)->eliminar($producto->imagen);
        });
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function medidas(): HasMany
    {
        return $this->hasMany(Medida::class)->orderBy('orden');
    }

    public function scopeActivos($query)
    {
        return $query->where('activo', true)->orderBy('orden');
    }

    public function subcategoria(): BelongsTo
    {
        return $this->belongsTo(Subcategoria::class);
    }
}