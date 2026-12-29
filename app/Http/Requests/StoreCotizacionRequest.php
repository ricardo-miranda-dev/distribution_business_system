<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCotizacionRequest extends FormRequest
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
        return [
            'fecha_hora'=>'required',
            'impuesto'=>'required',
            'numero_comprobante'=>'required|unique:cotizaciones,numero_comprobante|max:255',
            'total'=>'required|numeric',
            'cliente_id'=>'required|exists:clientes,id',
            'validez' => 'required|date',
            'user_id'=>'required|exists:users,id',
            'comprobante_id'=>'required|exists:comprobantes,id',
            
            'arrayidproducto' => 'required|array|min:1',
            'arrayidproducto.*' => 'exists:productos,id',

            'arraycantidad' => 'required|array',
            'arraycantidad.*' => 'required|integer|min:1',

            'arrayprecioventa' => 'required|array',
            'arrayprecioventa.*' => 'required|numeric|min:0',

            'arraydescuento' => 'nullable|array',
            'arraydescuento.*' => 'nullable|numeric|min:0',

            
            'arrayidlote' => 'required|array',
            'arrayidlote.*' => 'exists:lote_productos,id',

            'sucursal_id' => 'required|exists:sucursal,id',
            'clasificacion' => 'required|max:255',
        ];
    }
}
