<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cliente extends Model
{
    use HasFactory;
    
    public function Persona() {
        return $this->belongsTo(Persona::class);
    }
    
    public function ventas() {
        return $this->hasMany(Venta::class);
    }

    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class);
    }

    public function categoria()
    {
        return $this->belongsTo(ClienteCategoria::class, 'cliente_categoria_id');
    }

    public function scopeOrderByPersona($query)
    {
        return $query->join('personas', 'clientes.persona_id', '=', 'personas.id')
            ->orderBy('personas.razon_social')
            ->select('clientes.*');
    }

    protected $fillable = ['persona_id','cliente_categoria_id'];
}
