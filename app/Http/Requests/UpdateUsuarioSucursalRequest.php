<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateUsuarioSucursalRequest extends FormRequest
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
        $usuarioSucursal = $this->route('usuariosxsucursale');

        $rules = [
            'user_id' => 'required|exists:users,id',
            'sucursal_id' => 'required|exists:sucursal,id',
            'es_default' => ['required', 'boolean'],
        ];

        if ((int)$this->es_default === 1) {
            $rules['es_default'][] = Rule::unique('usuario_sucursal')
                ->where(function ($query) {
                    return $query->where('user_id', $this->user_id)
                                 ->where('es_default', 1);
                })
                ->ignore($usuarioSucursal->id);
        }

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'user_id' => 'usuario',
            'sucursal_id' => 'sucursal',
            'es_default' => 'sucursal por defecto',
        ];
    }
}
