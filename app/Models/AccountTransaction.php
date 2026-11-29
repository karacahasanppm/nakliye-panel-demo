<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AccountTransaction extends Model
{
    protected $guarded = [];

    protected $casts = ['date' => 'date', 'amount' => 'decimal:2'];

    public const TYPES = [
        'hizmet' => 'Taşıma bedeli (alacak)',
        'tahsilat' => 'Tahsilat',
        'alim' => 'Alım (borç)',
        'odeme' => 'Ödeme',
    ];

    public function account(): BelongsTo
    {
        return $this->belongsTo(Account::class);
    }
}
