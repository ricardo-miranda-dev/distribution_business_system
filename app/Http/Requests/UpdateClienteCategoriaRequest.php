<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClienteCategoriaRequest extends FormRequest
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
        $cliecategoria = $this->route('cliecategoria');
        return [        
        
            'nombre' => 'required|max:60|unique:cliente_categorias,nombre,'.$cliecategoria->id,
            'descripcion' => 'nullable|max:255'
        ];
        
    }
}
