<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMedidaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'diametro' => ['required', 'numeric', 'min:0'],
            'capacidad' => ['required', 'numeric', 'min:0'],
            'unidad_capacidad' => ['nullable', 'string', 'max:10'],
            'orden' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
