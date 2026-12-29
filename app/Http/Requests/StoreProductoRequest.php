<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductoRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
       // \Log::info('REQUEST AUTHORIZE: ' . now()->format('H:i:s.u'));
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
       // \Log::info('REQUEST RULES START: ' . now()->format('H:i:s.u'));
        return [
            'codigo'=>'required|unique:productos,codigo|max:50',
            'nombre'=>'required|unique:productos,nombre|max:80',
            'descripcion'=>'nullable|max:255',
            'fecha_vencimiento'=>'nullable|date',
            'img_path'=>'nullable|image|mimes:png,jpg,jpeg|max:2048',
            'marca_id' => 'required|integer',      
            'presentacione_id' => 'required|integer',
            'categorias'=>'required',
            'regsan'=>'nullable|max:255',
            'ubicacion'=>'nullable|max:20'
        ];
       // \Log::info('REQUEST RULES END: ' . now()->format('H:i:s.u'));
    }
    
    public function attributes() {
       return[
           'marca_id' => 'marca',
           'presentacione_id' => 'presentación'
       ]; 
    }
}
