<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSucursalRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $sucursal = $this->route('sucursale');

        return [
            'emisor' => 'required|string|max:400',
            'ruc' => 'required|string|max:20',
            'matriz' => 'required|string|max:400',
            'sucursal' => 'required|string|max:200',
            'correo' => 'required|email|max:400',
            'telefono' => 'required|string|max:20',
            'lleva_cont' => 'required|string|max:10',
            'estado' => 'nullable|integer',
            'usuario_id' => 'nullable|exists:users,id',
        ];
    }

    public function attributes(): array
    {
        return [
            'emisor' => 'emisor',
            'ruc' => 'RUC',
            'matriz' => 'dirección matriz',
            'sucursal' => 'nombre de la sucursal',
            'correo' => 'correo electrónico',
            'telefono' => 'teléfono',
            'lleva_cont' => 'lleva contabilidad',
            'estado' => 'estado',
            'usuario_id' => 'usuario',
        ];
    }
}
