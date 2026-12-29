<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Producto extends Model
{
    use HasFactory;
    
    public function compras() {
        return $this->belongsToMany(Compra::class)->withTimestamps()->withPivot('cantidad','precio_compra','precio_venta');
    }
    
    public function ventas() {
        return $this->belongsToMany(Venta::class)->withTimestamps()->withPivot('cantidad','precio_venta','descuento');
    }

    public function cotizaciones()
    {
        return $this->belongsToMany(Cotizacion::class, 'cotizacion_producto')
            ->withPivot('cantidad', 'precio_venta', 'descuento', 'lote_producto_id')
            ->withTimestamps();
    }
    
    public function categorias() {
        return $this->belongsToMany(Categoria::class)->withTimestamps();
    }
    
    public function marca() {
        return $this->belongsTo(Marca::class);
    }
    
    public function presentacione() {
        return $this->belongsTo(Presentacione::class);
    }

    public function lotes()
    {
        return $this->hasMany(LoteProducto::class, 'producto_id');
    }

    public function kardex()
    {
        return $this->hasMany(Kardex::class, 'producto_id');
    }

    public function compraProductos()
    {
        return $this->hasMany(CompraProducto::class, 'producto_id');
    }

    public function stocks()
    {
        return $this->hasMany(Stock::class);
    }

    public function precios()
    {
        return $this->hasMany(PrecioProducto::class);
    }

    public function precioActual()
    {
        return $this->hasOne(PrecioProducto::class)
            ->where('activo', true);
    }

    protected $fillable = ['codigo','nombre','descripcion','fecha_vencimiento','marca_id','presentacione_id','img_path','regsan','ubicacion'];
    //public function handleUploadImage($image) {
    //    $file = $image;
    //    $name = time().$file->getClientOriginalName();
        //$file->move(public_path().'/img/productos/',$name);
    //    Storage::putFileAs('public/productos', $file,$name,'public');
    //    return $name;
    //}
    public function handleUploadImage($file)
    {
        $name = time().'_'.$file->getClientOriginalName();

        $file->move(public_path('storage/productos'), $name);

        return $name;
    }
}
