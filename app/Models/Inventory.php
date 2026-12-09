<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Inventory extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'producto',
        'modelo',
        'marca',
        'cantidad',
        'serial',
        'observaciones',
        'departamento',
    ];

    /**
     * Get the department that owns the inventory item.
     */
    public function department(): BelongsTo
    {
        return $this->belongsTo(Department::class, 'departamento');
    }
}
