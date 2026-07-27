<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Producto extends Model
{
    protected $table = 'productos';
    protected $primaryKey = 'id';

    protected $fillable = [

        'codigo',
        'nombre',
        'presentacion',
        'precio',
        'stock',
        'estado'
    ];

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function ofertas(): BelongsToMany
    {
        return $this->belongsToMany(
            Oferta::class,
            'oferta_producto'
        );
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(DetallePreventa::class);
    }
}
