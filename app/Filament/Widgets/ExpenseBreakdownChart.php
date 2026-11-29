<?php

namespace App\Filament\Widgets;

use App\Support\Metrics;
use Filament\Widgets\ChartWidget;

class ExpenseBreakdownChart extends ChartWidget
{
    protected static ?string $heading = 'Bu ay gider dağılımı';

    protected static ?int $sort = 3;

    protected static ?string $maxHeight = '260px';

    protected function getData(): array
    {
        $b = Metrics::expenseBreakdown(now()->startOfMonth(), now()->endOfMonth());

        return [
            'datasets' => [[
                'data' => array_map('round', array_values($b)),
                'backgroundColor' => ['#f59e0b', '#3b82f6', '#ef4444', '#94a3b8'],
                'borderWidth' => 0,
            ]],
            'labels' => array_keys($b),
        ];
    }

    protected function getType(): string
    {
        return 'doughnut';
    }

    protected function getOptions(): array
    {
        return ['plugins' => ['legend' => ['position' => 'right']], 'scales' => ['x' => ['display' => false], 'y' => ['display' => false]]];
    }
}
