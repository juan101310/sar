<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    use HasFactory;

    protected $fillable = [
        'plate',
        'brand',
        'model',
        'year',
        'color',
        'capacity',
        'status',
        'description',
    ];

    protected $casts = [
        'year' => 'integer',
    ];

    /**
     * Get the routes for this vehicle.
     */
    public function routes()
    {
        return $this->hasMany(Route::class);
    }

    /**
     * Check if vehicle is active.
     */
    public function isActive()
    {
        return $this->status === 'active';
    }
}
