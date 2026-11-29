<?php

namespace App\Filament\Widgets;

use App\Models\Vehicle;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;

class VehicleCosts extends BaseWidget
{
    protected static ?int $sort = 4;

    protected static ?string $heading = 'Araç bazında bu ay';

    public function table(Table $table): Table
    {
        $m = [now()->startOfMonth(), now()->endOfMonth()];

        return $table
            ->query(Vehicle::query()
                ->where('is_active', true)
                ->withSum(['financeEntries as income' => fn ($q) => $q->where('kind', 'gelir')->whereBetween('date', $m)], 'amount')
                ->withSum(['fuelEntries as fuel' => fn ($q) => $q->whereBetween('date', $m)], 'total')
                ->withSum(['fuelEntries as liters' => fn ($q) => $q->whereBetween('date', $m)], 'liters')
                ->withSum(['maintenanceRecords as maint' => fn ($q) => $q->whereBetween('date', $m)], 'cost'))
            ->paginated(false)
            ->columns([
                Tables\Columns\TextColumn::make('plate')->label('Araç')->weight('bold'),
                Tables\Columns\TextColumn::make('income')->label('Gelir')->formatStateUsing(fn ($state) => \App\Support\Metrics::tl((float) $state))->default(0)->alignEnd(),
                Tables\Columns\TextColumn::make('fuel')->label('Mazot')->formatStateUsing(fn ($state) => \App\Support\Metrics::tl((float) $state))->default(0)->alignEnd(),
                Tables\Columns\TextColumn::make('maint')->label('Bakım')->formatStateUsing(fn ($state) => \App\Support\Metrics::tl((float) $state))->default(0)->alignEnd(),
                Tables\Columns\TextColumn::make('kalan')->label('Brüt katkı')->alignEnd()->weight('medium')
                    ->state(fn ($record) => (float) $record->income - (float) $record->fuel - (float) $record->maint)
                    ->formatStateUsing(fn ($state) => \App\Support\Metrics::tl((float) $state))
                    ->color(fn ($state) => $state >= 0 ? 'success' : 'danger'),
            ]);
    }
}
