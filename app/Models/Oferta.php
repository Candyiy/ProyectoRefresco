<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Oferta extends Model
{
    protected $table = 'ofertas';

    protected $primaryKey = 'id';

    protected $fillable = [
        'nombre',
        'descuento',
        'fecha_inicio',
        'fecha_fin',
        'estado'
    ];

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(
            Producto::class,
            'oferta_producto'
        );
    }
}
