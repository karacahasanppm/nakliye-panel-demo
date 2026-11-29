<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    protected $guarded = [];

    public const TYPES = ['musteri' => 'Müşteri', 'tedarikci' => 'Tedarikçi'];

    public function transactions(): HasMany
    {
        return $this->hasMany(AccountTransaction::class);
    }

    /**
     * Müşteri için: bizim alacağımız (hizmet - tahsilat).
     * Tedarikçi için: bizim borcumuz (alım - ödeme).
     */
    public function balance(): float
    {
        $sums = $this->transactions()->selectRaw('type, SUM(amount) as total')->groupBy('type')->pluck('total', 'type');

        return $this->type === 'musteri'
            ? (float) ($sums['hizmet'] ?? 0) - (float) ($sums['tahsilat'] ?? 0)
            : (float) ($sums['alim'] ?? 0) - (float) ($sums['odeme'] ?? 0);
    }
}
