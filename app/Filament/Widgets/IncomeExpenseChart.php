<?php

namespace App\Filament\Widgets;

use App\Support\Metrics;
use Filament\Widgets\ChartWidget;

class IncomeExpenseChart extends ChartWidget
{
    protected static ?string $heading = 'Son 6 ay gelir / gider';

    protected static ?int $sort = 2;

    protected static ?string $maxHeight = '280px';

    protected function getData(): array
    {
        $labels = $income = $expense = [];
        for ($i = 5; $i >= 0; $i--) {
            $m = now()->subMonthsNoOverflow($i);
            $from = $m->copy()->startOfMonth();
            $to = $m->copy()->endOfMonth();
            $labels[] = $m->translatedFormat('M Y');
            $income[] = round(Metrics::income($from, $to));
            $expense[] = round(Metrics::expense($from, $to));
        }

        return [
            'datasets' => [
                ['label' => 'Gelir', 'data' => $income, 'backgroundColor' => '#10b981', 'borderColor' => '#10b981'],
                ['label' => 'Gider', 'data' => $expense, 'backgroundColor' => '#f59e0b', 'borderColor' => '#f59e0b'],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
