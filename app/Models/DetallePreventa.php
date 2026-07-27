<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DetallePreventa extends Model
{
     protected $table = 'detalle_preventas';

    protected $fillable = [
        'preventa_id',
        'producto_id',
        'cantidad',
        'precio',
        'subtotal'
    ];

    public function preventa(): BelongsTo
    {
        return $this->belongsTo(Preventa::class);
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }
}
