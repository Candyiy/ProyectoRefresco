<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Devolucion extends Model
{
    protected $table = 'devolucions';

    protected $fillable = [
        'preventa_id',
        'encargado_id',
        'fecha',
        'motivo',
        'observacion'
    ];

    public function preventa(): BelongsTo
    {
        return $this->belongsTo(Preventa::class);
    }

    public function encargado(): BelongsTo
    {
        return $this->belongsTo(
            Usuario::class,
            'encargado_id'
        );
    }
}
