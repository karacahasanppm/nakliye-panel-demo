<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FuelEntry extends Model
{
    protected $guarded = [];

    protected $casts = ['date' => 'date', 'liters' => 'decimal:2', 'unit_price' => 'decimal:2', 'total' => 'decimal:2'];

    protected static function booted(): void
    {
        static::saving(function (FuelEntry $entry) {
            $entry->total = round((float) $entry->liters * (float) $entry->unit_price, 2);
        });
    }

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}
