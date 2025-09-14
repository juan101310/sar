<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'route_id',
        'passenger_name',
        'passenger_phone',
        'passenger_email',
        'status',
        'boarding_time',
        'arrival_time',
        'notes',
    ];

    protected $casts = [
        'boarding_time' => 'datetime',
        'arrival_time' => 'datetime',
    ];

    /**
     * Get the route for this attendance.
     */
    public function route()
    {
        return $this->belongsTo(Route::class);
    }

    /**
     * Check if attendance is confirmed.
     */
    public function isConfirmed()
    {
        return $this->status === 'confirmed';
    }

    /**
     * Check if attendance is pending.
     */
    public function isPending()
    {
        return $this->status === 'pending';
    }
}
