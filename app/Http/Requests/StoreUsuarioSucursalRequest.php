<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreUsuarioSucursalRequest extends FormRequest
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
        $rules = [
            'user_id' => 'required|exists:users,id',
            'sucursal_id' => 'required|exists:sucursal,id',
            'es_default' => ['required', 'boolean'],
        ];

        if ($this->es_default) {
            $rules['es_default'][] = Rule::unique('usuario_sucursal')
                ->where(function ($query) {
                    return $query->where('user_id', $this->user_id)
                                ->where('es_default', 1);
                });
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
