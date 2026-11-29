<?php

namespace App\Filament\Resources;

use App\Filament\Resources\MaintenanceRecordResource\Pages;
use App\Models\MaintenanceRecord;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Table;

class MaintenanceRecordResource extends Resource
{
    protected static ?string $model = MaintenanceRecord::class;

    protected static ?string $navigationIcon = 'heroicon-o-wrench-screwdriver';

    protected static ?string $navigationGroup = 'Filo';

    protected static ?string $modelLabel = 'Bakım kaydı';

    protected static ?string $pluralModelLabel = 'Bakım & Onarım';

    protected static ?int $navigationSort = 3;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\DatePicker::make('date')->label('Tarih')->required()->default(now())->native(false)->displayFormat('d.m.Y'),
                Forms\Components\Select::make('vehicle_id')->label('Araç')->relationship('vehicle', 'plate')->required()->searchable()->preload(),
                Forms\Components\Select::make('type')->label('İşlem')->required()->native(false)
                    ->options(collect(MaintenanceRecord::TYPES)->mapWithKeys(fn ($t) => [$t => $t])),
                Forms\Components\TextInput::make('cost')->label('Tutar')->numeric()->required()->minValue(0)->prefix('₺'),
                Forms\Components\TextInput::make('odometer_km')->label('Kilometre')->numeric()->suffix('km'),
                Forms\Components\TextInput::make('workshop')->label('Servis / usta'),
                Forms\Components\Textarea::make('notes')->label('Notlar')->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')->label('Tarih')->date('d.m.Y')->sortable(),
                Tables\Columns\TextColumn::make('vehicle.plate')->label('Araç')->weight('medium'),
                Tables\Columns\TextColumn::make('type')->label('İşlem')->badge()->color('gray'),
                Tables\Columns\TextColumn::make('workshop')->label('Servis')->toggleable(),
                Tables\Columns\TextColumn::make('odometer_km')->label('Km')->numeric(locale: 'tr')->toggleable(),
                Tables\Columns\TextColumn::make('cost')->label('Tutar')->money('TRY')->alignEnd()->sortable()
                    ->summarize(Sum::make()->label('Toplam')->money('TRY')),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('vehicle_id')->label('Araç')->relationship('vehicle', 'plate'),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->defaultSort('date', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListMaintenanceRecords::route('/'),
            'create' => Pages\CreateMaintenanceRecord::route('/create'),
            'edit' => Pages\EditMaintenanceRecord::route('/{record}/edit'),
        ];
    }
}
