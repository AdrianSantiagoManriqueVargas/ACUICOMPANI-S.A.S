<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateSubcategoriaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {

        $subcategoria = $this->route('subcategoria');

        return [
            'categoria_id' => ['required', 'exists:categorias,id'],
            'nombre' => ['required', 'string', 'max:255', Rule::unique('subcategorias', 'nombre')->where('categoria_id', $this->input('categoria_id'))->ignore($subcategoria)],
            'orden' => ['nullable', 'integer', 'min:0'],
            'activo' => ['required', 'boolean'],
        ];
    }
}
