<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FinanceEntry extends Model
{
    protected $guarded = [];

    protected $casts = ['date' => 'date', 'amount' => 'decimal:2'];

    public const KINDS = ['gelir' => 'Gelir', 'gider' => 'Gider'];

    public const CATEGORIES = [
        'gelir' => ['Konteyner taşıma', 'Liman içi taşıma', 'Bekleme ücreti', 'Diğer gelir'],
        'gider' => ['Otoyol / köprü', 'Liman giriş', 'Sigorta', 'Muayene / vergi', 'Ofis', 'Diğer gider'],
    ];

    public function vehicle(): BelongsTo
    {
        return $this->belongsTo(Vehicle::class);
    }

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
