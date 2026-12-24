<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Region extends Model
{
    protected $fillable = [
        'rajaongkir_city_id',
        'province',
        'city',
        'district',
        'postal_code',
        'label',
    ];

    public function orders()
    {
        return $this->hasMany(Order::class, 'region_id');
    }
}
