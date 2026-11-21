<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

class NosotrosController extends Controller
{
    public function index()
    {
        $areas = Categoria::activas()->get();

        return view('nosotros', compact('areas'));
    }
}
