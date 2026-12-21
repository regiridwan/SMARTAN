<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class Dispute extends Model
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'order_id',
        'complainant_id',
        'reason',
        'evidence_photo',
        'resolution_notes',
        'status',
        'refunded_amount',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id');
    }

    public function complainant()
    {
        return $this->belongsTo(User::class, 'complainant_id');
    }
}
