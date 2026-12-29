<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VentaItemBorrador extends Model
{
    protected $table = 'ventas_item_borrador';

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
        'lote_producto_id',
        'cantidad',
        'precio_venta',
        'descuento',
        'orden_fila',
        'estado',
        'error_detalle',
    ];

    protected $casts = [
        'cantidad'     => 'integer',
        'precio_venta' => 'decimal:2',
        'descuento'    => 'decimal:2',
        'orden_fila'   => 'integer',
        'estado'       => 'integer',
    ];

    public function producto()
    {
        return $this->belongsTo(Producto::class);
    }

    public function loteProducto()
    {
        return $this->belongsTo(LoteProducto::class, 'lote_producto_id');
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

    public function esPendiente(): bool
    {
        return $this->estado === self::ESTADO_PENDIENTE;
    }

    public function esError(): bool
    {
        return $this->estado === self::ESTADO_ERROR;
    }

    public function esProcesado(): bool
    {
        return $this->estado === self::ESTADO_PROCESADO;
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