<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Account extends Model
{
    use HasFactory;

    protected $fillable = [

        'account_type_id',
        'parent_id',

        'code',
        'name',

        'level',

        'allows_entries',

        'status',

    ];

    protected $casts = [

        'allows_entries' => 'boolean',
        'status'         => 'boolean',

    ];

    /*
    |--------------------------------------------------------------------------
    | RELACIONES
    |--------------------------------------------------------------------------
    */

    // Tipo de cuenta
    public function accountType()
    {
        return $this->belongsTo(AccountType::class);
    }

    // Cuenta padre
    public function parent()
    {
        return $this->belongsTo(Account::class, 'parent_id');
    }

    // Cuentas hijas
    public function children()
    {
        return $this->hasMany(Account::class, 'parent_id')
                    ->orderBy('code');
    }

    /*
    |--------------------------------------------------------------------------
    | HELPERS
    |--------------------------------------------------------------------------
    */

    // Saber si es una cuenta de movimiento
    public function isLeaf()
    {
        return $this->allows_entries;
    }

    // Saber si es una cuenta agrupadora
    public function isGroup()
    {
        return !$this->allows_entries;
    }
}