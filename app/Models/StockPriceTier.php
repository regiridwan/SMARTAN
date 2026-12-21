<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockPriceTier extends Model
{
    protected $fillable = [
        'harvest_stock_id',
        'min_qty_kg',
        'price_per_kg',
    ];

    public function harvestStock()
    {
        return $this->belongsTo(HarvestStock::class, 'harvest_stock_id');
    }
}
