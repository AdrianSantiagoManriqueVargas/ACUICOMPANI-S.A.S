<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Categoria;
use App\Models\Producto;
use App\Models\Medida;

class DashboardController extends Controller
{
    public function index()
    {
        $resumen = [
            'categorias' => Categoria::count(),
            'categorias_activas' => Categoria::where('activo', true)->count(),
            'productos' => Producto::count(),
            'productos_activos' => Producto::where('activo', true)->count(),
            'medidas' => Medida::count(),
        ];

        $alertas = [
            'productos_sin_imagen' => Producto::whereNull('imagen')->count(),
            'productos_sin_medidas' => Producto::doesntHave('medidas')->count(),
        ];

        $ultimosProductos = Producto::with('categoria')
            ->latest('updated_at')
            ->take(5)
            ->get();

        // Corregido: 'orden' en lugar de 'order'
        $categoriasConteo = Categoria::withCount('productos')
            ->orderBy('orden')
            ->get();

        return view('admin.dashboard', compact('resumen', 'alertas', 'ultimosProductos', 'categoriasConteo'));
    }
}