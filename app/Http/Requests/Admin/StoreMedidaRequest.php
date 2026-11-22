<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class StoreMedidaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'diametro' => ['required', 'numeric', 'min:0.01', 'max:9999.99'],
            'capacidad' => ['required', 'numeric', 'min:0.01', 'max:99999999.99'],
            'unidad_capacidad' => ['nullable', 'string', 'max:10'],
            'orden' => ['nullable', 'integer', 'min:0'],
        ];
    }

    public function attributes(): array
    {
        return [
            'diametro' => 'diámetro',
            'capacidad' => 'capacidad',
            'unidad_capacidad' => 'unidad de capacidad',
            'orden' => 'orden',
        ];
    }
}