<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        Categoria::create([
            'nombre' => 'Tanques y reservorios',
            'slug' => 'tanques-y-reservorios',
            'descripcion' => 'Tanques tipo australiano en acero galvanizado y estanques en platina con geomembrana, para almacenamiento de agua y proyectos acuícolas.',
            'imagen' => 'tanque-2-anillos-01.jpg',
            'orden' => 1,
        ]);
    }
}