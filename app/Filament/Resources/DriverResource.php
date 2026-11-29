<?php

namespace App\Filament\Resources;

use App\Filament\Resources\DriverResource\Pages;
use App\Models\Driver;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class DriverResource extends Resource
{
    protected static ?string $model = Driver::class;

    protected static ?string $navigationIcon = 'heroicon-o-user-group';

    protected static ?string $navigationGroup = 'Personel';

    protected static ?string $modelLabel = 'Şoför';

    protected static ?string $pluralModelLabel = 'Şoförler';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\TextInput::make('name')->label('Ad soyad')->required(),
                Forms\Components\TextInput::make('phone')->label('Telefon')->tel(),
                Forms\Components\Select::make('vehicle_id')->label('Zimmetli araç')->relationship('vehicle', 'plate')->searchable()->preload(),
                Forms\Components\TextInput::make('base_salary')->label('Net maaş')->numeric()->prefix('₺')->minValue(0),
                Forms\Components\DatePicker::make('started_at')->label('İşe başlama')->native(false)->displayFormat('d.m.Y'),
                Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        $month = [now()->startOfMonth(), now()->endOfMonth()];

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withSum(['payments as prim_month' => fn ($q) => $q->where('type', 'prim')->whereBetween('date', $month)], 'amount')
                ->withSum(['payments as avans_month' => fn ($q) => $q->where('type', 'avans')->whereBetween('date', $month)], 'amount'))
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Şoför')->searchable()->sortable()->weight('medium'),
                Tables\Columns\TextColumn::make('phone')->label('Telefon'),
                Tables\Columns\TextColumn::make('vehicle.plate')->label('Araç')->placeholder('—'),
                Tables\Columns\TextColumn::make('base_salary')->label('Net maaş')->money('TRY')->alignEnd(),
                Tables\Columns\TextColumn::make('prim_month')->label('Bu ay prim')->money('TRY')->alignEnd()->placeholder('₺0,00'),
                Tables\Columns\TextColumn::make('avans_month')->label('Bu ay avans')->money('TRY')->alignEnd()->placeholder('₺0,00'),
                Tables\Columns\TextColumn::make('started_at')->label('Başlama')->date('d.m.Y')->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->defaultSort('name');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListDrivers::route('/'),
            'create' => Pages\CreateDriver::route('/create'),
            'edit' => Pages\EditDriver::route('/{record}/edit'),
        ];
    }
}
