<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DriverProfile extends Model
{
    protected $fillable = [
        'user_id',
        'vehicle_type',
        'vehicle_plate',
        'max_capacity_kg',
        'has_cold_chain',
        'kyc_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
