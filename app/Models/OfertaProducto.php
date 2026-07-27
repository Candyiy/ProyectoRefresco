<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OfertaProducto extends Model
{
    protected $table = 'oferta_producto';

    public $timestamps = false;

    protected $fillable = [
        'oferta_id',
        'producto_id'
    ];
}
