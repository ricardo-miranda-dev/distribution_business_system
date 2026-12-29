<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarifa extends Model
{
    protected $table = 'tarifas';
    protected $fillable = [
        'nombre', 'tipo_vehiculo_id', 'valor_hora',
        'minutos_tolerancia', 'fraccion_minima_horas',
        'hora_inicio', 'hora_fin', 'prioridad', 'activa',
    ];
    protected $casts = [
        'valor_hora' => 'decimal:2',
        'minutos_tolerancia' => 'integer',
        'fraccion_minima_horas' => 'integer',
        'prioridad' => 'integer',
        'activa' => 'boolean',
    ];

    public function tipoVehiculo() { return $this->belongsTo(TipoVehiculo::class); }
    public function tickets()      { return $this->hasMany(Ticket::class); }

    public function scopeActivas($q) { return $q->where('activa', true); }

    public function esNocturna(): bool
    {
        return $this->hora_inicio !== null && $this->hora_fin !== null;
    }
}