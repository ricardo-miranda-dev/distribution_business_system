<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockLote extends Model
{
    use HasFactory;

    protected $table = 'stock_lote';

    protected $fillable = [
        'lote_producto_id',
        'sucursal_id',
        'ubicacion',
        'cantidad'
    ];

    public function loteProducto()
    {
        return $this->belongsTo(LoteProducto::class, 'lote_producto_id');
    }
}
