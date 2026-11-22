<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreCategoriaRequest;
use App\Http\Requests\Admin\UpdateCategoriaRequest;
use App\Models\Categoria;
use App\Services\ImagenService;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class CategoriaController extends Controller
{
    public function __construct(private ImagenService $imagenes)
    {
    }

    public function index(Request $request)
    {
        $categorias = Categoria::withCount('productos')
            ->when($request->filled('buscar'), function ($query) use ($request) {
                $query->where('nombre', 'like', '%' . $request->buscar . '%')
                      ->orWhere('descripcion', 'like', '%' . $request->buscar . '%');
            })
            ->orderBy('orden')
            ->get();

        return view('admin.categorias.index', compact('categorias'));
    }

    public function create()
    {
        return view('admin.categorias.create');
    }

    public function store(StoreCategoriaRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['nombre']);
        $data['activo'] = $request->boolean('activo');

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $this->imagenes->guardar($request->file('imagen'), $data['slug']);
        }

        Categoria::create($data);

        return redirect()->route('admin.categorias.index')->with('mensaje', 'Categoría creada correctamente.');
    }

    public function edit(Categoria $categoria)
    {
        return view('admin.categorias.edit', compact('categoria'));
    }

    public function update(UpdateCategoriaRequest $request, Categoria $categoria)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['nombre']);
        $data['activo'] = $request->boolean('activo');

        if ($request->hasFile('imagen')) {
            $this->imagenes->eliminar($categoria->imagen); // Borra la imagen previa
            $data['imagen'] = $this->imagenes->guardar($request->file('imagen'), $data['slug']);
        }

        $categoria->update($data);

        return redirect()->route('admin.categorias.index')->with('mensaje', 'Categoría actualizada correctamente.');
    }

    public function destroy(Categoria $categoria)
    {
        // El hook deleting del modelo Categoria borra automáticamente su imagen
        // y las imágenes de todos sus productos asociados.
        $categoria->delete();

        return redirect()->route('admin.categorias.index')->with('mensaje', 'Categoría y sus productos asociados eliminados correctamente.');
    }
}