<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
    
    public function ventas() {
        return $this->hasMany(Venta::class);
    }

    public function cotizaciones()
    {
        return $this->hasMany(Cotizacion::class);
    }

    public function sucursales()
    {
        return $this->belongsToMany(
            Sucursal::class,
            'usuario_sucursal',
            'user_id',       
            'sucursal_id'     
        )
        ->withPivot('es_default', 'user_reg_id')
        ->withTimestamps();
    }

    public function sucursalDefault()
    {
        return $this->sucursales()
            ->wherePivot('es_default', true)
            ->first();
    }

    public function preciosRegistrados()
    {
        return $this->hasMany(PrecioProducto::class, 'user_id');
    }

    public function abonos()
    {
        return $this->hasMany(Abono::class, 'user_id', 'id');
    }

    public function anticipos()
    {
        return $this->hasMany(Anticipo::class, 'user_id', 'id');
    }
}
