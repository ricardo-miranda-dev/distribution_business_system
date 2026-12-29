<?php
 
namespace App\Models;
 
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
 
class ComprobanteElectronico extends Model
{
    use HasFactory;
 
    // Nombre distinto de "Comprobante" para no chocar con el modelo existente
    // de la tabla comprobantes (tipos de comprobante de ventas). 
    protected $table = 'comprobantes_electronicos';
 
    public const ESTADO_GENERADO   = 'generado';
    public const ESTADO_FIRMADO    = 'firmado';
    public const ESTADO_RECIBIDO   = 'recibido';
    public const ESTADO_AUTORIZADO = 'autorizado';
    public const ESTADO_RECHAZADO  = 'rechazado';
    public const ESTADO_PENDIENTE  = 'pendiente';
 
    protected $fillable = [
        'venta_id',
        'sucursal_id',
        'tipo',
        'ambiente',
        'establecimiento',
        'punto_emision',
        'secuencial',
        'clave_acceso',
        'estado',
        'xml_generado',
        'xml_firmado',
        'xml_autorizado',
        'numero_autorizacion',
        'fecha_autorizacion',
        'mensajes',
        'intentos',
        'ultimo_intento_at',
    ];
 
    protected $casts = [
        'ambiente'           => 'integer',
        'mensajes'           => 'array',
        'intentos'           => 'integer',
        'fecha_autorizacion' => 'datetime',
        'ultimo_intento_at'  => 'datetime',
    ];
 
    // Los XML pesan; no los incluimos al serializar a JSON/array
    protected $hidden = [
        'xml_generado',
        'xml_firmado',
        'xml_autorizado',
    ];
 
    public function venta()
    {
        return $this->belongsTo(Venta::class);
    }
 
    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }
 
    public function estaAutorizado(): bool
    {
        return $this->estado === self::ESTADO_AUTORIZADO;
    }
 
    public function numeroFactura(): string
    {
        return "{$this->establecimiento}-{$this->punto_emision}-{$this->secuencial}";
    }
}