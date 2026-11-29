<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaintenanceRecord extends Model
{
    protected $guarded = [];

    protected $casts = ['date' => 'date', 'cost' => 'decimal:2'];

    public const TYPES = ['Periyodik bakım', 'Lastik', 'Fren', 'Arıza / tamir', 'Muayene hazırlığı'];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }
}
