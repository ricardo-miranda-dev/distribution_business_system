<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompraItemBorrador extends Model
{
    protected $table = 'compras_item_borrador';

    // =========================
    // ESTADOS
    // =========================
    public const ESTADO_PENDIENTE = 1;
    public const ESTADO_ERROR     = 2;
    public const ESTADO_PROCESADO = 3;

    public const ESTADOS = [
        self::ESTADO_PENDIENTE => 'Pendiente',
        self::ESTADO_ERROR     => 'Error',
        self::ESTADO_PROCESADO => 'Procesado',
    ];

    protected $fillable = [
        'user_id',
        'producto_id',
        'cantidad',
        'codigo_lote',
        'fecha_vencimiento',
        'ubicacion',
        'precio_compra',
        'precio_venta',
        'orden_fila',
        'estado',
        'error_detalle',
    ];

    protected $casts = [
        'cantidad'          => 'integer',
        'fecha_vencimiento' => 'date',
        'precio_compra'     => 'decimal:4',
        'precio_venta'      => 'decimal:4',
        'orden_fila'        => 'integer',
        'estado'            => 'integer',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // =========================
    // HELPERS
    // =========================
    public function getEstadoTextoAttribute(): string
    {
        return self::ESTADOS[$this->estado] ?? 'Desconocido';
    }

    // =========================
    // SCOPES
    // =========================

    /**
     * Scope: items activos del borrador (pendientes y error).
     */
    public function scopeActivos($query)
    {
        return $query->whereIn('estado', [
            self::ESTADO_PENDIENTE,
            self::ESTADO_ERROR,
        ]);
    }

    /**
     * Scope: items procesados (historial).
     */
    public function scopeProcesados($query)
    {
        return $query->where('estado', self::ESTADO_PROCESADO);
    }
}