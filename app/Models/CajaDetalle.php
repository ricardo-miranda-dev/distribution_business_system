<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CajaDetalle extends Model
{
    use HasFactory;

    protected $fillable = [
        'caja_id',
        'forma_pago',
        'tipo_movimiento',
        'monto_sistema',
        'monto_contado',
        'observaciones'
    ];

    public function caja()
    {
        return $this->belongsTo(CajaCabecera::class, 'caja_id');
    }
}
