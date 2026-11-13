<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreMedidaRequest;
use App\Http\Requests\Admin\UpdateMedidaRequest;
use App\Models\Medida;
use App\Models\Producto;

class MedidaController extends Controller
{
    public function store(StoreMedidaRequest $request, Producto $producto)
    {
        $data = $request->validated();
        $data['unidad_capacidad'] = $data['unidad_capacidad'] ?? 'L';
        $data['producto_id'] = $producto->id;

        Medida::create($data);

        return back()->with('mensaje', 'Medida agregada correctamente.');
    }

    public function update(UpdateMedidaRequest $request, Producto $producto, Medida $medida)
    {
        $medida->update($request->validated());

        return back()->with('mensaje', 'Medida actualizada correctamente.');
    }

    public function destroy(Producto $producto, Medida $medida)
    {
        $medida->delete();

        return back()->with('mensaje', 'Medida eliminada.');
    }
}
