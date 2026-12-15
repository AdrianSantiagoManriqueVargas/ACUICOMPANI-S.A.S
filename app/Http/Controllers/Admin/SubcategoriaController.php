<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSubcategoriaRequest;
use App\Http\Requests\Admin\UpdateSubcategoriaRequest;
use App\Models\Categoria;
use App\Models\Subcategoria;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SubcategoriaController extends Controller
{

    public function index(): View
    {
        $subcategorias = Subcategoria::with('categoria')->withCount('productos')->orderBy('categoria_id')->orderBy('orden')->paginate(10);

        return view('admin.subcategorias.index', compact('subcategorias'));
    }

    public function create(): View
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('admin.subcategorias.create', compact('categorias'));
    }

    public function store(StoreSubcategoriaRequest $request): RedirectResponse
    {
        $datos = $request->validated();

        $datos['slug'] = $this->generarSlug($datos['nombre'], $datos['categoria_id']);

        $datos['activo'] = $request->boolean('activo');

        Subcategoria::create($datos);

        return redirect()->route('admin.subcategorias.index')->with('mensaje', 'Subcategoría creada correctamente.');
    }

    public function show()
    {
        //
    }

    public function edit(Subcategoria $subcategoria): View
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('admin.subcategorias.edit', compact('subcategoria', 'categorias'));
    }

    public function update(UpdateSubcategoriaRequest $request, Subcategoria $subcategoria): RedirectResponse
    {
        $datos = $request->validated();

        $datos['slug'] = $this->generarSlug($datos['nombre'], $datos['categoria_id'], $subcategoria->id);

        $datos['activo'] = $request->boolean('activo');

        $subcategoria->update($datos);

        return redirect()->route('admin.subcategorias.index')->with('mensaje', 'Subcategoría actualizada correctamente.');
    }

    public function destroy(Subcategoria $subcategoria): RedirectResponse
    {
        $subcategoria->delete();

        return redirect()->route('admin.subcategorias.index')->with('mensaje', 'Subcategoría eliminada correctamente.');
    }

     private function generarSlug(
        string $nombre,
        int $categoriaId,
        ?int $ignorarId = null
    ): string {
        $base = Str::slug($nombre);
        $slug = $base;
        $contador = 1;

        while (
            Subcategoria::where('categoria_id', $categoriaId)
                ->where('slug', $slug)
                ->when($ignorarId, function ($query) use ($ignorarId) {
                    $query->where('id', '!=', $ignorarId);
                })
                ->exists()
        ) {
            $slug = $base . '-' . $contador;
            $contador++;
        }

        return $slug;
    }
}
