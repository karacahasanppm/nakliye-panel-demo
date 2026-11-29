<?php

namespace App\Filament\Resources;

use App\Filament\Resources\VehicleResource\Pages;
use App\Models\Vehicle;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class VehicleResource extends Resource
{
    protected static ?string $model = Vehicle::class;

    protected static ?string $navigationIcon = 'heroicon-o-truck';

    protected static ?string $navigationGroup = 'Filo';

    protected static ?string $modelLabel = 'Araç';

    protected static ?string $pluralModelLabel = 'Araçlar';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\TextInput::make('plate')->label('Plaka')->required()->unique(ignoreRecord: true)->maxLength(20),
                Forms\Components\TextInput::make('brand_model')->label('Marka / model')->required(),
                Forms\Components\Select::make('type')->label('Araç tipi')->options(Vehicle::TYPES)->required()->native(false),
                Forms\Components\TextInput::make('model_year')->label('Model yılı')->numeric()->minValue(1990)->maxValue(2030),
                Forms\Components\Toggle::make('is_active')->label('Aktif')->default(true),
                Forms\Components\Textarea::make('notes')->label('Notlar')->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        $month = [now()->startOfMonth(), now()->endOfMonth()];

        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withSum(['fuelEntries as fuel_month' => fn ($q) => $q->whereBetween('date', $month)], 'total')
                ->withSum(['maintenanceRecords as maintenance_month' => fn ($q) => $q->whereBetween('date', $month)], 'cost'))
            ->columns([
                Tables\Columns\TextColumn::make('plate')->label('Plaka')->searchable()->sortable()->weight('bold'),
                Tables\Columns\TextColumn::make('brand_model')->label('Marka / model'),
                Tables\Columns\TextColumn::make('type')->label('Tip')->formatStateUsing(fn ($state) => Vehicle::TYPES[$state] ?? $state),
                Tables\Columns\TextColumn::make('model_year')->label('Yıl'),
                Tables\Columns\TextColumn::make('drivers.name')->label('Şoför')->placeholder('—'),
                Tables\Columns\TextColumn::make('fuel_month')->label('Bu ay mazot')->money('TRY')->placeholder('₺0,00'),
                Tables\Columns\TextColumn::make('maintenance_month')->label('Bu ay bakım')->money('TRY')->placeholder('₺0,00'),
                Tables\Columns\IconColumn::make('is_active')->label('Aktif')->boolean(),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->defaultSort('plate');
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListVehicles::route('/'),
            'create' => Pages\CreateVehicle::route('/create'),
            'edit' => Pages\EditVehicle::route('/{record}/edit'),
        ];
    }
}
