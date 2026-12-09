<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Communication extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'orden',
        'fecha',
        'numero_oficio',
        'de',
        'para',
        'asunto',
    ];
}
