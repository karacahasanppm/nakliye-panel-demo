<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DriverPaymentResource\Pages;
use App\Models\DriverPayment;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DriverPaymentResource extends Resource
{
    protected static ?string $model = DriverPayment::class;

    protected static ?string $navigationIcon = 'heroicon-o-wallet';

    protected static ?string $navigationGroup = 'Personel';

    protected static ?string $modelLabel = 'Ödeme';

    protected static ?string $pluralModelLabel = 'Maaş & Prim';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\DatePicker::make('date')->label('Tarih')->required()->default(now())->native(false)->displayFormat('d.m.Y'),
                Forms\Components\Select::make('driver_id')->label('Şoför')->relationship('driver', 'name')->required()->searchable()->preload(),
                Forms\Components\Select::make('type')->label('Ödeme tipi')->options(DriverPayment::TYPES)->required()->native(false),
                Forms\Components\TextInput::make('amount')->label('Tutar')->numeric()->required()->minValue(0)->prefix('₺'),
                Forms\Components\TextInput::make('description')->label('Açıklama')->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')->label('Tarih')->date('d.m.Y')->sortable(),
                Tables\Columns\TextColumn::make('driver.name')->label('Şoför')->weight('medium')->searchable(),
                Tables\Columns\TextColumn::make('type')->label('Tip')->badge()
                    ->formatStateUsing(fn (string $state) => DriverPayment::TYPES[$state] ?? $state)
                    ->color(fn (string $state) => match ($state) { 'maas' => 'info', 'prim' => 'success', default => 'warning' }),
                Tables\Columns\TextColumn::make('description')->label('Açıklama')->limit(40),
                Tables\Columns\TextColumn::make('amount')->label('Tutar')->money('TRY')->alignEnd()->sortable()
                    ->summarize(Sum::make()->label('Toplam')->money('TRY')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')->label('Tip')->options(DriverPayment::TYPES),
                Tables\Filters\SelectFilter::make('driver_id')->label('Şoför')->relationship('driver', 'name'),
                Tables\Filters\Filter::make('bu_ay')->label('Bu ay')
                    ->query(fn (Builder $query) => $query->whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()])),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->defaultSort('date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDriverPayments::route('/'),
            'create' => Pages\CreateDriverPayment::route('/create'),
            'edit' => Pages\EditDriverPayment::route('/{record}/edit'),
        ];
    }
}
