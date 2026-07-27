<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Preventa extends Model
{protected $table = 'preventas';

    protected $fillable = [
        /*'cliente_id',
        'preventista_id',*/
        'fecha',
        'total',
        'estado'
    ];

    public function cliente(): BelongsTo
    {
        return $this->belongsTo(Cliente::class);
    }

    public function preventista(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'preventista_id'
        );
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePreventa::class);
    }

    public function asignacionRuta(): HasOne
    {
        return $this->hasOne(AsignacionRuta::class);
    }

    public function devoluciones(): HasMany
    {
        return $this->hasMany(Devolucion::class);
    }
}
