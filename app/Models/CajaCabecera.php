<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CajaCabecera extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'sucursal_id',
        'fecha_apertura',
        'fecha_cierre',
        'usuario_apertura',
        'usuario_cierre',
        'estado',
        'total_efectivo',
        'total_tarjeta',
        'total_transferencia',
        'total_esperado',
        'total_contado',
        'observaciones'
    ];

    public function detalles()
    {
        return $this->hasMany(CajaDetalle::class, 'caja_id');
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class, 'sucursal_id');
    }

    public function usuarioApertura()
    {
        return $this->belongsTo(User::class, 'usuario_apertura');
    }

    public function usuarioCierre()
    {
        return $this->belongsTo(User::class, 'usuario_cierre');
    }
}
