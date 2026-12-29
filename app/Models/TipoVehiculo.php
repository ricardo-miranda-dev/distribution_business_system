<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipoVehiculo extends Model
{
    protected $table = 'tipos_vehiculo';
    protected $fillable = ['nombre', 'codigo', 'activo'];
    protected $casts = ['activo' => 'boolean'];

    public function cubiculos() { return $this->hasMany(Cubiculo::class); }
    public function tarifas()   { return $this->hasMany(Tarifa::class); }
    public function tickets()   { return $this->hasMany(Ticket::class); }

    public function scopeActivos($q) { return $q->where('activo', true); }
}