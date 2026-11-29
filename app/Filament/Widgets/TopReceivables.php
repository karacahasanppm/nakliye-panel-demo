<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\AccountResource;
use App\Models\Account;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Illuminate\Support\Facades\DB;

class TopReceivables extends BaseWidget
{
    protected static ?int $sort = 5;

    protected static ?string $heading = 'En yüksek alacaklar';

    public function table(Table $table): Table
    {
        $h = "(select coalesce(sum(amount),0) from account_transactions t where t.account_id = accounts.id and t.type = 'hizmet')";
        $c = "(select coalesce(sum(amount),0) from account_transactions t where t.account_id = accounts.id and t.type = 'tahsilat')";

        return $table
            ->query(Account::query()->where('type', 'musteri')
                ->select('accounts.*')
                ->selectRaw("$h - $c as bakiye")
                ->whereRaw("$h - $c > 0")
                ->orderByDesc('bakiye')
                ->limit(5))
            ->paginated(false)
            ->recordUrl(fn ($record) => AccountResource::getUrl('edit', ['record' => $record]))
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Müşteri')->weight('medium'),
                Tables\Columns\TextColumn::make('city')->label('Şehir'),
                Tables\Columns\TextColumn::make('bakiye')->label('Bakiye')->money('TRY')->alignEnd()->color('warning'),
            ]);
    }
}
