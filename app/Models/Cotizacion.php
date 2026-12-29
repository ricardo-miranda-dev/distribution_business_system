<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cotizacion extends Model
{
    use HasFactory;

    protected $table = 'cotizaciones';

    protected $fillable = [
        'fecha_hora',
        'validez',
        'impuesto',
        'numero_comprobante',
        'total',
        'estado',
        'cliente_id',
        'user_id',
        'comprobante_id',
        'sucursal_id',
        'clasificacion',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
        'validez' => 'date',
    ];
    
    public function cliente() {
        return $this->belongsTo(Cliente::class);
    }
    
    public function user() {
        return $this->belongsTo(User::class);
    }
    
    public function comprobante() {
        return $this->belongsTo(Comprobante::class);
    }
    
    public function productos()
    {
        return $this->belongsToMany(Producto::class, 'producto_cotizacion')
            ->withPivot('cantidad', 'precio_venta', 'descuento', 'lote_producto_id')
            ->withTimestamps();
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }
}
