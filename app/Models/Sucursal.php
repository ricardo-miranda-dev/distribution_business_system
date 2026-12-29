<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sucursal extends Model
{
    use HasFactory;

    protected $table = 'sucursal';

    protected $fillable = [
        'emisor',
        'ruc',
        'matriz',
        'sucursal',
        'correo',
        'telefono',
        'lleva_cont',
        'estado',
        'usuario_id',
        // Facturacion electronica SRI
        'nombre_comercial',
        'codigo_establecimiento',
        'punto_emision',
        'direccion_establecimiento',
        'contribuyente_especial',
        'regimen',
        'ambiente_sri',
        'proveedor_facturacion',
        'firma_p12_path',
        'firma_p12_clave',
    ];

    protected $casts = [
        'ambiente_sri'    => 'integer',
        // Se cifra con APP_KEY; si APP_KEY cambia, hay que volver a guardar la clave
        'firma_p12_clave' => 'encrypted',
    ];
 
    // Evita que la clave del certificado salga en toArray()/JSON
    protected $hidden = [
        'firma_p12_clave',
    ];

    public function ventas()
    {
        return $this->hasMany(Venta::class);
    }

    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class);
    }

    public function abonos()
    {
        return $this->hasMany(Abono::class, 'sucursal_id', 'id');
    }

    public function anticipos()
    {
        return $this->hasMany(Anticipo::class, 'sucursal_id', 'id');
    }

    public function comprobantesElectronicos()
    {
        return $this->hasMany(ComprobanteElectronico::class, 'sucursal_id');
    }
 
    public function usaSri(): bool
    {
        return $this->proveedor_facturacion === 'sri';
    }
 
    public function enProduccionSri(): bool
    {
        return $this->ambiente_sri === 2;
    }
}
