<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UsuarioSucursal extends Model
{
    use HasFactory;

    protected $table = 'usuario_sucursal';

    protected $fillable = [
        'user_id',
        'sucursal_id',
        'user_reg_id',
        'es_default'
    ];

    protected $casts = [
        'es_default' => 'boolean',
    ];

    
    public function usuario()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    
    public function sucursal()
    {
        return $this->belongsTo(Sucursal::class);
    }

    
    public function usuarioRegistro()
    {
        return $this->belongsTo(User::class, 'user_reg_id');
    }
    
}
