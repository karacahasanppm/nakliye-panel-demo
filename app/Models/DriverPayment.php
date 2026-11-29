<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DriverPayment extends Model
{
    protected $guarded = [];

    protected $casts = ['date' => 'date', 'amount' => 'decimal:2'];

    public const TYPES = ['maas' => 'Maaş', 'prim' => 'Prim', 'avans' => 'Avans'];

    public function driver(): BelongsTo
    {
        return $this->belongsTo(Driver::class);
    }
}
