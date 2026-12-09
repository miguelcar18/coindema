<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Permission extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'cedula',
        'nombre',
        'cargo',
        'tipo_personal',
        'adscrito',
        'tipo_permiso',
        'duracion',
        'desde',
        'hasta',
        'suplente',
        'aprobacion',
    ];
}
