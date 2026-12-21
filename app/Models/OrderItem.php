<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'harvest_stock_id',
        'qty_kg',
        'price_per_kg',
        'subtotal',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function harvestStock()
    {
        return $this->belongsTo(HarvestStock::class, 'harvest_stock_id');
    }

    public function shipmentBags()
    {
        return $this->hasMany(ShipmentBag::class, 'order_item_id');
    }
}
