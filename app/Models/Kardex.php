<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kardex extends Model
{
    use HasFactory;
    protected $table = 'kardex';

    protected $fillable = [
        'producto_id',
        'lote_producto_id',
        'cantidad',
        'tipo_transaccion',
        'bodega_origen_id',
        'bodega_destino_id',
        'costo',
        'observacion',
        'referencia_tipo',
        'referencia_id',
        'usuario_id',
    ];


    

    public function producto()
    {
        return $this->belongsTo(Producto::class, 'producto_id');
    }

    public function lote()
    {
        return $this->belongsTo(LoteProducto::class, 'lote_producto_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function sucursalOrigen()
    {
        return $this->belongsTo(Sucursal::class, 'bodega_origen_id');
    }

    public function sucursalDestino()
    {
        return $this->belongsTo(Sucursal::class, 'bodega_destino_id');
    }
    

    public static function calcularStock($productoId)
    {
        return self::where('producto_id', $productoId)
            ->selectRaw("
                SUM(
                    CASE
                        WHEN tipo_transaccion IN (1,4) THEN cantidad
                        WHEN tipo_transaccion IN (2,5) THEN -cantidad
                        ELSE 0
                    END
                ) as stock
            ")
            ->value('stock') ?? 0;
    }

}
