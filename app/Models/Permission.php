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
        'id_card',
        'name',
        'position',
        'staff_type',
        'assigned_to',
        'permission_type',
        'duration',
        'since',
        'until',
        'substitute',
        'approval',
    ];
}
