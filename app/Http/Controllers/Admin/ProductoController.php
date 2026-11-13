<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductoRequest;
use App\Http\Requests\Admin\UpdateProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use App\Services\ImagenService;
use Illuminate\Support\Str;

class ProductoController extends Controller
{
    public function __construct(private ImagenService $imagenes)
    {
    }

    public function index()
    {
        $productos = Producto::with('categoria')->withCount('medidas')->orderBy('orden')->get();

        return view('admin.productos.index', compact('productos'));
    }

    public function create()
    {
        $categorias = Categoria::orderBy('nombre')->get();

        return view('admin.productos.create', compact('categorias'));
    }

    public function store(StoreProductoRequest $request)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['nombre']);
        $data['activo'] = $request->boolean('activo');

        if ($request->hasFile('imagen')) {
            $data['imagen'] = $this->imagenes->guardar($request->file('imagen'), $data['slug']);
        }

        Producto::create($data);

        return redirect()->route('admin.productos.index')->with('mensaje', 'Producto creado correctamente.');
    }

    public function edit(Producto $producto)
    {
        $categorias = Categoria::orderBy('nombre')->get();
        $producto->load('medidas');

        return view('admin.productos.edit', compact('producto', 'categorias'));
    }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['nombre']);
        $data['activo'] = $request->boolean('activo');

        if ($request->hasFile('imagen')) {
            $this->imagenes->eliminar($producto->imagen); // Borra la anterior si existía
            $data['imagen'] = $this->imagenes->guardar($request->file('imagen'), $data['slug']);
        }

        $producto->update($data);

        return redirect()->route('admin.productos.index')->with('mensaje', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        $producto->delete();

        return redirect()->route('admin.productos.index')->with('mensaje', 'Producto eliminado.');
    }
}