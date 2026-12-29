<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Venta extends Model
{
    use HasFactory;
    
    protected $guarded = ['id'];


    protected $fillable = [
        'fecha_hora',
        'impuesto',
        'numero_comprobante',
        'total',
        'comprobante_id',
        'cliente_id',
        'user_id',
        'sucursal_id',
        'clave_acceso',
        'estado_api',
        'error_api',
        'cotizacion_id',
        'forma_pago',
    ];

    protected $casts = [
        'fecha_hora' => 'datetime',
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
        return $this->belongsToMany(Producto::class)
            ->withPivot('cantidad', 'precio_venta', 'descuento', 'lote_producto_id')
            ->withTimestamps();
    }

    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    public function comprobanteElectronico()
    {
        return $this->hasOne(ComprobanteElectronico::class, 'venta_id')
            ->where('tipo', '01')
            ->latest('id');
    }
}
