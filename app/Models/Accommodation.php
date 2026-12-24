<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Accommodation extends Model
{
    use HasFactory, HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'name',
        'vehicle_type',
        'plate_number',
        'capacity_kg',
        'condition_status',
        'condition_notes',
        'verified_by',
        'verified_at',
        'is_active',
    ];

    protected $casts = [
        'capacity_kg' => 'decimal:2',
        'verified_at' => 'datetime',
        'is_active' => 'boolean',
    ];

    /**
     * Relasi ke User yang melakukan verifikasi akomodasi.
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
