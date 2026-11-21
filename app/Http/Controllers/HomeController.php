<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

class HomeController extends Controller
{
    public function index()
    {
        // Trae las categorías activas directamente de la base de datos
        $soluciones = Categoria::activas()->take(4)->get();

        return view('home', compact('soluciones'));
    }
}