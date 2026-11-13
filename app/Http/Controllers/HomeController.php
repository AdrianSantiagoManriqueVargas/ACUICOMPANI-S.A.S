<?php

namespace App\Http\Controllers;

class HomeController extends Controller
{
    public function index()
    {
        $soluciones = [
            [
                'numero' => '01',
                'nombre' => 'Tanques y reservorios',
                'descripcion' => 'Tanques tipo australiano y estanques en geomembrana, fabricados a la medida para almacenamiento de agua y proyectos acuícolas.',
                'imagen' => 'tanque-2-anillos-01.jpg',
                'alt' => 'Tanque tipo australiano en acero galvanizado',
            ],
            [
                'numero' => '02',
                'nombre' => 'Alevinos',
                'descripcion' => 'Especies comerciales certificadas para cultivos acuícolas, bajo estándares biológicos de la acuicultura.',
                'imagen' => null,
                'alt' => 'Alevinos para cultivo acuícola',
            ],
            [
                'numero' => '03',
                'nombre' => 'Equipos acuícolas',
                'descripcion' => 'Sistemas de aireación, medición de calidad de agua y biofiltración para proyectos piscícolas.',
                'imagen' => null,
                'alt' => 'Equipos de aireación acuícola',
            ],
            [
                'numero' => '04',
                'nombre' => 'Geomembranas',
                'descripcion' => 'Impermeabilización de tanques, lagos y reservorios con geomembranas HDPE de alta densidad.',
                'imagen' => 'geomembrana-lago-01.jpg',
                'alt' => 'Reservorio impermeabilizado con geomembrana',
            ],
        ];

        $valores = [
            [
                'titulo' => 'Innovación sostenible',
                'descripcion' => 'Integración de energía solar y tecnología para optimizar procesos hídricos y acuícolas.',
                'icono' => '<circle cx="12" cy="12" r="4" /><path d="M12 3v2M12 19v2M3 12h2M19 12h2M5.6 5.6 7 7M17 17l1.4 1.4M5.6 18.4 7 17M17 7l1.4-1.4" />',
            ],
            [
                'titulo' => 'Calidad y garantía',
                'descripcion' => 'Estándares rigurosos en soldadura e instalación de geomembranas y equipos.',
                'icono' => '<path d="M12 3 5 6v5c0 4.8 2.8 8 7 10 4.2-2 7-5.2 7-10V6Z" /><path d="m9.5 12 1.7 1.7 3.5-4" />',
            ],
            [
                'titulo' => 'Compromiso ambiental',
                'descripcion' => 'Promoción del uso eficiente del agua y energías limpias.',
                'icono' => '<path d="M12 3s6 6.2 6 10.5a6 6 0 0 1-12 0C6 9.2 12 3 12 3Z" />',
            ],
            [
                'titulo' => 'Acompañamiento técnico',
                'descripcion' => 'Asesoría personalizada para asegurar el éxito operativo de cada cliente.',
                'icono' => '<path d="M14.5 6.5a4 4 0 0 0-5 5L4 17l3 3 5.5-5.5a4 4 0 0 0 5-5l-2.7 2.7-3-3Z" /><path d="m5.5 18.5 1-1" />',
            ],
        ];

        return view('home', compact('soluciones', 'valores'));
    }
}
