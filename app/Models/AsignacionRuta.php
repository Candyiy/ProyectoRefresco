<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AsignacionRuta extends Model
{
    protected $table = 'asignacion_rutas';

    protected $fillable = [
        'ruta_id',
        'camion_id',
        'preventa_id',
        'fecha'
    ];

    public function ruta(): BelongsTo
    {
        return $this->belongsTo(Ruta::class);
    }

    public function camion(): BelongsTo
    {
        return $this->belongsTo(Camion::class);
    }

    public function preventa(): BelongsTo
    {
        return $this->belongsTo(Preventa::class);
    }
}
