<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FuelEntryResource\Pages;
use App\Models\FuelEntry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FuelEntryResource extends Resource
{
    protected static ?string $model = FuelEntry::class;

    protected static ?string $navigationIcon = 'heroicon-o-fire';

    protected static ?string $navigationGroup = 'Filo';

    protected static ?string $modelLabel = 'Mazot kaydı';

    protected static ?string $pluralModelLabel = 'Mazot';

    protected static ?int $navigationSort = 2;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\DatePicker::make('date')->label('Tarih')->required()->default(now())->native(false)->displayFormat('d.m.Y'),
                Forms\Components\Select::make('vehicle_id')->label('Araç')->relationship('vehicle', 'plate')->required()->searchable()->preload(),
                Forms\Components\Select::make('driver_id')->label('Şoför')->relationship('driver', 'name')->searchable()->preload(),
                Forms\Components\TextInput::make('station')->label('İstasyon'),
                Forms\Components\TextInput::make('liters')->label('Litre')->numeric()->required()->minValue(0)->suffix('L'),
                Forms\Components\TextInput::make('unit_price')->label('Birim fiyat')->numeric()->required()->minValue(0)->prefix('₺'),
                Forms\Components\TextInput::make('odometer_km')->label('Kilometre')->numeric()->suffix('km'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')->label('Tarih')->date('d.m.Y')->sortable(),
                Tables\Columns\TextColumn::make('vehicle.plate')->label('Araç')->weight('medium'),
                Tables\Columns\TextColumn::make('driver.name')->label('Şoför')->placeholder('—'),
                Tables\Columns\TextColumn::make('station')->label('İstasyon')->toggleable(),
                Tables\Columns\TextColumn::make('odometer_km')->label('Km')->numeric(locale: 'tr')->toggleable(),
                Tables\Columns\TextColumn::make('liters')->label('Litre')->numeric(2, locale: 'tr')->alignEnd()
                    ->summarize(Sum::make()->label('Toplam')->numeric(2, locale: 'tr')),
                Tables\Columns\TextColumn::make('unit_price')->label('Birim')->money('TRY')->alignEnd(),
                Tables\Columns\TextColumn::make('total')->label('Tutar')->money('TRY')->alignEnd()->sortable()
                    ->summarize(Sum::make()->label('Toplam')->money('TRY')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('vehicle_id')->label('Araç')->relationship('vehicle', 'plate'),
                Tables\Filters\Filter::make('bu_ay')->label('Bu ay')
                    ->query(fn (Builder $query) => $query->whereBetween('date', [now()->startOfMonth(), now()->endOfMonth()])),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
            ->defaultSort('date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListFuelEntries::route('/'),
            'create' => Pages\CreateFuelEntry::route('/create'),
            'edit' => Pages\EditFuelEntry::route('/{record}/edit'),
        ];
    }
}
