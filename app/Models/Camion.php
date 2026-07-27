<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Camion extends Model
{
    protected $table = 'camions';

    protected $fillable = [
        'placa',
        'conductor',
        'telefono',
        'estado'
    ];

    public function asignaciones(): HasMany
    {
        return $this->hasMany(AsignacionRuta::class);
    }
}
