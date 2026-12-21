<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'order_id',
        'driver_id',
        'status',
        'pickup_lat',
        'pickup_lng',
        'delivery_lat',
        'delivery_lng',
        'pod_photo',
        'pod_signature',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function driver()
    {
        return $this->belongsTo(User::class, 'driver_id');
    }

    public function bags()
    {
        return $this->hasMany(ShipmentBag::class, 'shipment_id');
    }

    public function logs()
    {
        return $this->hasMany(ShipmentLog::class, 'shipment_id');
    }
}
