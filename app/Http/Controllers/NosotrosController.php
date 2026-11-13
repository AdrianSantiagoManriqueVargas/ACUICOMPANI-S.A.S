<?php

namespace App\Http\Controllers;

class NosotrosController extends Controller
{
    public function index()
    {
        $areas = [
            [
                'titulo' => 'Geomembranas',
                'descripcion' => 'Venta e impermeabilización de lagos y reservorios con geomembrana, con soldadura e instalación rigurosas.',
                'imagen' => 'solucion-geomembranas.jpg',
            ],
            [
                'titulo' => 'Reservorios de agua',
                'descripcion' => 'Diseño e instalación de infraestructura hídrica para almacenar y manejar el agua de cada proyecto.',
                'imagen' => 'solucion-tanques.jpg',
            ],
            [
                'titulo' => 'Aireación y calidad del agua',
                'descripcion' => 'Equipos de oxigenación y control de calidad del agua para mejorar el rendimiento productivo.',
                'imagen' => 'solucion-equipos.jpg',
            ],
            [
                'titulo' => 'Energía solar',
                'descripcion' => 'Iluminación y energía solar fotovoltaica para operar de forma limpia y eficiente.',
                'imagen' => null,
            ],
        ];

        return view('nosotros', compact('areas'));
    }
}
