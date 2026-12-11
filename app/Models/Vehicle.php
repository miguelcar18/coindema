<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Vehicle extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'unit',
        'brand',
        'model',
        'plate',
        'serial',
        'body',
        'engine_serial',
        'color',
        'department_id',
        'status',
    ];

    /**
     * Get the department that owns the vehicle.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class);
    }
}
