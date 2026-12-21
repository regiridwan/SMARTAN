<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FarmerProfile extends Model
{
    protected $fillable = [
        'user_id',
        'farm_name',
        'address',
        'latitude',
        'longitude',
        'ktp_number',
        'kyc_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
