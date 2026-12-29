<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrecioProducto extends Model
{
    use HasFactory;
    
    protected $table = 'precio_productos';

    protected $fillable = [
        'producto_id',
        'pvp',
        'p2',
        'p3',
        'activo',
        'user_id',
        'fecha_inicio',
        'fecha_fin',
    ];

    protected $casts = [
        'activo' => 'boolean',
        'fecha_inicio' => 'datetime',
        'fecha_fin' => 'datetime',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /*
    |--------------------------------------------------------------------------
    | SCOPES
    |--------------------------------------------------------------------------
    */

    // Solo precios activos
    public function scopeActivo($query)
    {
        return $query->where('activo', true);
    }

    // Último precio por producto
    public function scopeActual($query, $productoId)
    {
        return $query->where('producto_id', $productoId)
                     ->where('activo', true);
    }
}
