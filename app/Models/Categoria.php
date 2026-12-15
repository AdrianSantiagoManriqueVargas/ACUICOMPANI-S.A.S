<?php

namespace App\Models;

use App\Services\ImagenService;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends Model
{
    protected $fillable = [
        'nombre',
        'slug',
        'descripcion',
        'imagen',
        'orden',
        'activo',
    ];

    protected function casts(): array
    {
        return [
            'activo' => 'boolean',
            'orden' => 'integer',
        ];
    }

    /**
     * Limpieza automática de imágenes al eliminar una categoría.
     */
    protected static function booted(): void
    {
        static::deleting(function (Categoria $categoria) {
            $imagenes = app(ImagenService::class);

            // 1. Eliminar imágenes de todos los productos que pertenecían a esta categoría
            foreach ($categoria->productos as $producto) {
                $imagenes->eliminar($producto->imagen);
            }

            // 2. Eliminar la imagen propia de la categoría
            $imagenes->eliminar($categoria->imagen);
        });
    }

    public function productos(): HasMany
    {
        return $this->hasMany(Producto::class);
    }

    public function scopeActivas($query)
    {
        return $query->where('activo', true)->orderBy('orden');
    }

    public function subcategorias(): HasMany
{
    return $this->hasMany(Subcategoria::class);
}
}