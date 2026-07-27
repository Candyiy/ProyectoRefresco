<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ruta extends Model
{
    protected $table = 'rutas';

    protected $fillable = [
        'nombre',
        'zona',
        'estado'
    ];

    public function asignaciones(): HasMany
    {
        return $this->hasMany(AsignacionRuta::class);
    }
}
