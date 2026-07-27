<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cliente extends Model
{
    protected $table = 'clientes';

    protected $fillable = [
        'nit_ci',
        'nombre',
        'direccion',
        'telefono',
        'estado'
    ];

    public function preventas(): HasMany
    {
        return $this->hasMany(Preventa::class);
    }
}
