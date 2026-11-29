<?php

namespace App\Filament\Widgets;

use App\Support\Metrics;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected int|string|array $columnSpan = 'full';

    protected function getStats(): array
    {
        $from = now()->startOfMonth();
        $to = now()->endOfMonth();
        $pFrom = now()->subMonthNoOverflow()->startOfMonth();
        $pTo = now()->subMonthNoOverflow()->endOfMonth();

        $income = Metrics::income($from, $to);
        $expense = Metrics::expense($from, $to);
        $pIncome = Metrics::income($pFrom, $pTo);
        $net = $income - $expense;

        $spark = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonthsNoOverflow($i);
            $spark[] = round(Metrics::income($m->copy()->startOfMonth(), $m->copy()->endOfMonth()) / 1000);
        }

        $diff = $pIncome > 0 ? (($income - $pIncome) / $pIncome) * 100 : 0;

        return [
            Stat::make('Bu ay gelir', Metrics::tl($income))
                ->description(($diff >= 0 ? '+' : '').number_format($diff, 1, ',', '.').'% geçen aya göre')
                ->descriptionIcon($diff >= 0 ? 'heroicon-m-arrow-trending-up' : 'heroicon-m-arrow-trending-down')
                ->color($diff >= 0 ? 'success' : 'danger')
                ->chart($spark),
            Stat::make('Bu ay gider', Metrics::tl($expense))
                ->description('Mazot, personel, bakım ve diğer')
                ->descriptionIcon('heroicon-m-receipt-percent')
                ->color('warning'),
            Stat::make('Net kâr (bu ay)', Metrics::tl($net))
                ->description($income > 0 ? 'Kâr marjı %'.number_format($net / $income * 100, 1, ',', '.') : '—')
                ->color($net >= 0 ? 'success' : 'danger'),
            Stat::make('Açık alacak', Metrics::tl(Metrics::receivables()))
                ->description('Tedarikçi borcu: '.Metrics::tl(Metrics::payables()))
                ->descriptionIcon('heroicon-m-scale')
                ->color('info'),
        ];
    }
}
