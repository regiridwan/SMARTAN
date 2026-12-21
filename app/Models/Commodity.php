<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Commodity extends Model
{
    protected $fillable = [
        'name',
        'category',
        'unit',
        'shrinkage_tolerance_pct',
        'description',
    ];

    public function harvestStocks()
    {
        return $this->hasMany(HarvestStock::class, 'commodity_id');
    }
}
