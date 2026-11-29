<?php

namespace App\Support;

use App\Models\Account;
use App\Models\AccountTransaction;
use App\Models\DriverPayment;
use App\Models\FinanceEntry;
use App\Models\FuelEntry;
use App\Models\MaintenanceRecord;
use Carbon\CarbonInterface;

class Metrics
{
    public static function income(CarbonInterface $from, CarbonInterface $to): float
    {
        return (float) FinanceEntry::where('kind', 'gelir')->whereBetween('date', [$from, $to])->sum('amount');
    }

    public static function expenseBreakdown(CarbonInterface $from, CarbonInterface $to): array
    {
        return [
            'Mazot' => (float) FuelEntry::whereBetween('date', [$from, $to])->sum('total'),
            'Personel' => (float) DriverPayment::whereIn('type', ['maas', 'prim'])->whereBetween('date', [$from, $to])->sum('amount'),
            'Bakım' => (float) MaintenanceRecord::whereBetween('date', [$from, $to])->sum('cost'),
            'Diğer' => (float) FinanceEntry::where('kind', 'gider')->whereBetween('date', [$from, $to])->sum('amount'),
        ];
    }

    public static function expense(CarbonInterface $from, CarbonInterface $to): float
    {
        return array_sum(self::expenseBreakdown($from, $to));
    }

    public static function receivables(): float
    {
        $h = (float) AccountTransaction::where('type', 'hizmet')->whereHas('account', fn ($q) => $q->where('type', 'musteri'))->sum('amount');
        $t = (float) AccountTransaction::where('type', 'tahsilat')->whereHas('account', fn ($q) => $q->where('type', 'musteri'))->sum('amount');

        return $h - $t;
    }

    public static function payables(): float
    {
        $a = (float) AccountTransaction::where('type', 'alim')->whereHas('account', fn ($q) => $q->where('type', 'tedarikci'))->sum('amount');
        $o = (float) AccountTransaction::where('type', 'odeme')->whereHas('account', fn ($q) => $q->where('type', 'tedarikci'))->sum('amount');

        return $a - $o;
    }

    public static function tl(float $v): string
    {
        return '₺'.number_format($v, 0, ',', '.');
    }
}
