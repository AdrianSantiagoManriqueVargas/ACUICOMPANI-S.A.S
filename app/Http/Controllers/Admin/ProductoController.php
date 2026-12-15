<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductoRequest;
use App\Http\Requests\Admin\UpdateProductoRequest;
use App\Models\Categoria;
use App\Models\Producto;
use App\Services\ImagenService;
use Illuminate\Support\Str;
use Illuminate\Http\Request;

class ProductoController extends Controller
{
    public function __construct(private ImagenService $imagenes)
    {
    }

    public function index(Request $request)
    {
        $categorias = Categoria::orderBy('nombre')->get();

        $productos = Producto::with('categoria')
            ->withCount('medidas')
            ->when($request->filled('buscar'), fn ($q) => $q->where('nombre', 'like', '%' . $request->buscar . '%'))
            ->when($request->filled('categoria_id'), fn ($q) => $q->where('categoria_id', $request->categoria_id))
            ->when($request->filtro === 'sin_imagen', fn ($q) => $q->whereNull('imagen'))
            ->when($request->filtro === 'sin_medidas', fn ($q) => $q->doesntHave('medidas'))
            ->orderBy('orden')
            ->paginate(10)
            ->withQueryString();

        return view('admin.productos.index', compact('productos', 'categorias'));
    }

    public function create()
    {
        $categorias = Categoria::with(['subcategorias' => fn ($query) => $query->orderBy('orden')])->orderBy('nombre')->get();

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
        $categorias = Categoria::with(['subcategorias' => fn ($query) => $query->orderBy('orden')])->orderBy('nombre')->get();

        $producto->load('medidas');

        return view('admin.productos.edit', compact('producto', 'categorias'));
    }

    public function update(UpdateProductoRequest $request, Producto $producto)
    {
        $data = $request->validated();
        $data['slug'] = Str::slug($data['nombre']);
        $data['activo'] = $request->boolean('activo');

        if ($request->hasFile('imagen')) {
            $this->imagenes->eliminar($producto->imagen);
            $data['imagen'] = $this->imagenes->guardar($request->file('imagen'), $data['slug']);
        }

        $producto->update($data);

        return redirect()->route('admin.productos.index')->with('mensaje', 'Producto actualizado correctamente.');
    }

    public function destroy(Producto $producto)
    {
        // El hook deleting del modelo Producto elimina su imagen física automáticamente
        $producto->delete();

        return redirect()->route('admin.productos.index')->with('mensaje', 'Producto eliminado correctamente.');
    }
}