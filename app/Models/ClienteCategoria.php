<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ClienteCategoria extends Model
{
    use HasFactory;

    protected $table = 'cliente_categorias';

    protected $fillable = [
        'nombre',
        'descripcion',
    ];

    /**
     * Relación: una categoría tiene muchos clientes
     */
    public function clientes()
    {
        return $this->hasMany(Cliente::class, 'cliente_categoria_id');
    }
}
