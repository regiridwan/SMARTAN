<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class HarvestStock extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'farmer_id',
        'commodity_id',
        'grade',
        'total_qty_kg',
        'available_qty_kg',
        'harvest_date',
        'planting_date',
        'status',
        'approval_status',
        'admin_notes',
        'approved_by',
        'approved_at',
    ];

    public function farmer()
    {
        return $this->belongsTo(User::class, 'farmer_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function commodity()
    {
        return $this->belongsTo(Commodity::class, 'commodity_id');
    }

    public function priceTiers()
    {
        return $this->hasMany(StockPriceTier::class, 'harvest_stock_id');
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class, 'harvest_stock_id');
    }
}
