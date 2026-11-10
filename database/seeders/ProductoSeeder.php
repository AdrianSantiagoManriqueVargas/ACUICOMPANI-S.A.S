<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producto;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $categoriaId = Categoria::where('slug', 'tanques-y-reservorios')->first()->id;

        Producto::create([
            'categoria_id' => $categoriaId,
            'nombre' => 'Tanque de 1 anillo sin techo',
            'slug' => 'tanque-1-anillo-sin-techo',
            'descripcion' => 'Tanque tipo australiano de 1.20 metros de altura, en acero galvanizado de alta calidad, con recubrimiento interior en geomembrana de PVC o HDPE.',
            'imagen' => 'tanque-1-anillo-01.jpg',
            'orden' => 1,
        ]);

        Producto::create([
            'categoria_id' => $categoriaId,
            'nombre' => 'Tanque de 2 anillos sin techo',
            'slug' => 'tanque-2-anillos-sin-techo',
            'descripcion' => 'Tanque tipo australiano de 2.30 metros de altura, en acero galvanizado de alta calidad, con recubrimiento interior en geomembrana de PVC o HDPE.',
            'imagen' => 'tanque-2-anillos-01.jpg',
            'orden' => 2,
        ]);

        Producto::create([
            'categoria_id' => $categoriaId,
            'nombre' => 'Tanque de 3 anillos sin techo',
            'slug' => 'tanque-3-anillos-sin-techo',
            'descripcion' => 'Tanque tipo australiano de 3.40 metros de altura, en acero galvanizado de alta calidad, con recubrimiento interior en geomembrana de PVC o HDPE.',
            'imagen' => 'tanque-3-anillos-01.jpg',
            'orden' => 3,
        ]);

        Producto::create([
            'categoria_id' => $categoriaId,
            'nombre' => 'Tanque de 4 anillos sin techo',
            'slug' => 'tanque-4-anillos-sin-techo',
            'descripcion' => 'Tanque tipo australiano de 4.50 metros de altura, en acero galvanizado de alta calidad, con recubrimiento interior en geomembrana de PVC o HDPE.',
            'imagen' => 'tanque-4-anillos-01.jpg',
            'orden' => 4,
        ]);

        Producto::create([
            'categoria_id' => $categoriaId,
            'nombre' => 'Estanque en platina',
            'slug' => 'estanque-en-platina',
            'descripcion' => 'Estanque elaborado en platina y ángulo de 1 1/2" x 1/8", con geomembrana HDPE de alta densidad calibre 40 de 1mm de espesor. Cuenta con su respectivo drenaje.',
            'imagen' => 'estanque-platina-01.jpg',
            'orden' => 5,
        ]);
    }
}