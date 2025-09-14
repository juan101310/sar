<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Route extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'origin',
        'destination',
        'departure_time',
        'arrival_time',
        'vehicle_id',
        'lider_id',
        'status',
        'date',
        'capacity_limit',
        'price',
    ];

    protected $casts = [
        'departure_time' => 'datetime',
        'arrival_time' => 'datetime',
        'date' => 'date',
        'price' => 'decimal:2',
    ];

    /**
     * Get the vehicle for this route.
     */
    public function vehicle()
    {
        return $this->belongsTo(Vehicle::class);
    }

    /**
     * Get the lider for this route.
     */
    public function lider()
    {
        return $this->belongsTo(User::class, 'lider_id');
    }

    /**
     * Get the attendances for this route.
     */
    public function attendances()
    {
        return $this->hasMany(Attendance::class);
    }

    /**
     * Check if route is active.
     */
    public function isActive()
    {
        return $this->status === 'active';
    }
}
