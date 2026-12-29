<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    protected $table = 'tickets';
    protected $fillable = [
        'codigo_barras', 'placa', 'tipo_vehiculo_id', 'cubiculo_id', 'tarifa_id',
        'fecha_hora_ingreso', 'fecha_hora_salida', 'minutos_totales', 'horas_cobradas',
        'tarifa_aplicada', 'subtotal', 'recargo', 'total',
        'metodo_pago', 'estado', 'motivo_anulacion',
        'user_ingreso_id', 'user_salida_id', 'user_anulacion_id',
    ];
    protected $casts = [
        'fecha_hora_ingreso' => 'datetime',
        'fecha_hora_salida'  => 'datetime',
        'tarifa_aplicada'    => 'decimal:2',
        'subtotal'           => 'decimal:2',
        'recargo'            => 'decimal:2',
        'total'              => 'decimal:2',
    ];

    public function tipoVehiculo() { return $this->belongsTo(TipoVehiculo::class); }
    public function cubiculo()     { return $this->belongsTo(Cubiculo::class); }
    public function tarifa()       { return $this->belongsTo(Tarifa::class); }
    public function userIngreso()  { return $this->belongsTo(User::class, 'user_ingreso_id'); }
    public function userSalida()   { return $this->belongsTo(User::class, 'user_salida_id'); }
    public function userAnulacion(){ return $this->belongsTo(User::class, 'user_anulacion_id'); }

    public function scopeAbiertos($q) { return $q->where('estado', 'abierto'); }
    public function scopeCerrados($q) { return $q->where('estado', 'cerrado'); }
    public function scopeDelDia($q, $fecha = null)
    {
        return $q->whereDate('fecha_hora_ingreso', $fecha ?? today());
    }

    public function getMetodoPagoLegibleAttribute(): string
    {
        return match($this->metodo_pago) {
            'efectivo'        => 'Efectivo',
            'transferencia'   => 'Transferencia',
            'tarjeta_credito' => 'Tarjeta Crédito',
            'tarjeta_debito'  => 'Tarjeta Débito',
            default           => '—',
        };
    }

    public function estaAbierto(): bool
    {
        return $this->estado === 'abierto';
    }

    public function estaCerrado(): bool
    {
        return $this->estado === 'cerrado';
    }

    public function estaAnulado(): bool
    {
        return $this->estado === 'anulado';
    }
}