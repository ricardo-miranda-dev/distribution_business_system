<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Cubiculo extends Model
{
    protected $table = 'cubiculos';
    protected $fillable = ['codigo', 'zona', 'tipo_vehiculo_id', 'estado'];

    public function tipoVehiculo() { return $this->belongsTo(TipoVehiculo::class); }
    public function tickets()      { return $this->hasMany(Ticket::class); }
    public function ticketAbierto(){ return $this->hasOne(Ticket::class)->where('estado', 'abierto'); }

    public function scopeLibres($q)   { return $q->where('estado', 'libre'); }
    public function scopeOcupados($q) { return $q->where('estado', 'ocupado'); }

    
}