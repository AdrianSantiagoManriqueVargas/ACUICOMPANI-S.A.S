<?php

namespace App\Http\Controllers;

use App\Models\Categoria;

class CatalogoController extends Controller
{
    public function index()
    {
        $categorias = Categoria::activas()->get();

        return view('catalogo.index', compact('categorias'));
    }

    public function show(string $slug)
    {
        // Solo cargamos los productos activos (sin medidas, pues no se muestran aquí)
        $categoria = Categoria::activas()
            ->where('slug', $slug)
            ->with(['productos' => fn ($query) => $query->activos()])
            ->firstOrFail();

        return view('catalogo.show', compact('categoria'));
    }

    public function producto(string $categoriaSlug, string $productoSlug)
    {
        $categoria = Categoria::activas()
            ->where('slug', $categoriaSlug)
            ->firstOrFail();

        // En la ficha técnica sí requerimos las medidas ordenadas
        $producto = $categoria->productos()
            ->activos()
            ->where('slug', $productoSlug)
            ->with('medidas')
            ->firstOrFail();

        return view('catalogo.producto', compact('categoria', 'producto'));
    }
}