<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Usuario extends Model
{
    protected $table = 'usuarios';

    protected $fillable = [
        'rol_id',
        'nombre',
        'apellido',
        'ci',
        'telefono',
        'correo',
        'usuario',
        'contrasena',
        'estado'
    ];

    protected $hidden = [
        'contrasena'
    ];

    public function rol(): BelongsTo
    {
        return $this->belongsTo(Rol::class);
    }

    public function preventas(): HasMany
    {
        return $this->hasMany(Preventa::class, 'preventista_id');
    }

    public function devoluciones(): HasMany
    {
        return $this->hasMany(Devolucion::class, 'encargado_id');
    }
}
