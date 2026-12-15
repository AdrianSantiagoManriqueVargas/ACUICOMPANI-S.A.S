<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'categoria_id' => ['required', 'exists:categorias,id'],
            'subcategoria_id' => ['nullable', Rule::exists('subcategorias', 'id')->where('categoria_id', $this->input('categoria_id'))],            'nombre' => [
                'required', 'string', 'max:255',
                Rule::unique('productos', 'nombre')->ignore($this->route('producto')),
            ],
            'descripcion' => ['nullable', 'string', 'max:2000'],
            'imagen' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:4096'],
            'orden' => ['nullable', 'integer', 'min:0'],
            'activo' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'categoria_id' => 'categoría',
            'subcategoria_id' => 'subcategoría',
            'nombre' => 'nombre del producto',
            'descripcion' => 'descripción',
            'imagen' => 'imagen',
            'orden' => 'orden',
        ];
    }
}