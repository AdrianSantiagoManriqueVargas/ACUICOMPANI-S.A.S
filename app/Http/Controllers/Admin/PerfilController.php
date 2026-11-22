<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdatePerfilRequest;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class PerfilController extends Controller
{
    public function edit(Request $request)
    {
        $usuario = $request->user();

        return view('admin.perfil.edit', compact('usuario'));
    }

    public function update(UpdatePerfilRequest $request)
    {
        $usuario = $request->user();
        $data = $request->validated();

        $usuario->name = $data['name'];
        $usuario->email = $data['email'];

        // Si se envió una nueva contraseña válida, se encripta y actualiza
        if (!empty($data['password'])) {
            $usuario->password = Hash::make($data['password']);
        }

        $usuario->save();

        return redirect()->route('admin.perfil.edit')->with('mensaje', 'Datos de cuenta y credenciales actualizados correctamente.');
    }
}