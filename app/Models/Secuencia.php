<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Secuencia extends Model
{
    use HasFactory;

    protected $table = 'secuencias';

    protected $fillable = [
        'sucursal_id',
        'factura',
        'recibo_cobro',
        'nota_venta',
        'cotizacion',
        'nota_credito',
        'nota_debito',
        'retencion',
        'guia_remision'
    ];
}
