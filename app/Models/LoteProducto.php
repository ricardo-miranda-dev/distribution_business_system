<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LoteProducto extends Model
{
    use HasFactory;
     protected $table = 'lote_productos';

    protected $fillable = [
        'producto_id',
        'compra_producto_id',
        'codigo_lote',
        'fecha_vencimiento',
        'cantidad',
        'costo',
        'activo',
    ];


    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function compraProducto()
    {
        return $this->belongsTo(CompraProducto::class, 'compra_producto_id');
    }

    public function kardex()
    {
        return $this->hasMany(Kardex::class, 'lote_producto_id');
    }

    public function stockLotes()
    {
        return $this->hasMany(StockLote::class, 'lote_producto_id');
    }
}
