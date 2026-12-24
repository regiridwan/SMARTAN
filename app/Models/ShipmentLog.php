<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShipmentLog extends Model
{
    protected $fillable = [
        'shipment_id',
        'status',
        'status_from',
        'status_to',
        'actor_id',
        'latitude',
        'longitude',
        'notes',
    ];

    public function shipment()
    {
        return $this->belongsTo(Shipment::class, 'shipment_id');
    }
}
