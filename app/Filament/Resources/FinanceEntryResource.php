<?php

namespace App\Filament\Resources;

use App\Filament\Resources\FinanceEntryResource\Pages;
use App\Models\FinanceEntry;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FinanceEntryResource extends Resource
{
    protected static ?string $model = FinanceEntry::class;

    protected static ?string $navigationIcon = 'heroicon-o-banknotes';

    protected static ?string $navigationGroup = 'Finans';

    protected static ?string $modelLabel = 'Gelir / gider kaydı';

    protected static ?string $pluralModelLabel = 'Gelir & Gider';

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\DatePicker::make('date')->label('Tarih')->required()->default(now())->native(false)->displayFormat('d.m.Y'),
                Forms\Components\ToggleButtons::make('kind')->label('Tür')->options(FinanceEntry::KINDS)->required()->inline()->live()
                    ->colors(['gelir' => 'success', 'gider' => 'danger'])->default('gelir'),
                Forms\Components\Select::make('category')->label('Kategori')->required()->native(false)
                    ->options(fn (Get $get) => collect(FinanceEntry::CATEGORIES[$get('kind') ?? 'gelir'])->mapWithKeys(fn ($c) => [$c => $c])),
                Forms\Components\TextInput::make('amount')->label('Tutar')->numeric()->prefix('₺')->required()->minValue(0),
                Forms\Components\Select::make('vehicle_id')->label('Araç')->relationship('vehicle', 'plate')->searchable()->preload(),
                Forms\Components\Select::make('account_id')->label('Cari')->relationship('account', 'name')->searchable()->preload(),
                Forms\Components\TextInput::make('description')->label('Açıklama')->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')->label('Tarih')->date('d.m.Y')->sortable(),
                Tables\Columns\TextColumn::make('kind')->label('Tür')->badge()
                    ->formatStateUsing(fn (string $state) => FinanceEntry::KINDS[$state] ?? $state)
                    ->color(fn (string $state) => $state === 'gelir' ? 'success' : 'danger'),
                Tables\Columns\TextColumn::make('category')->label('Kategori')->searchable(),
                Tables\Columns\TextColumn::make('vehicle.plate')->label('Araç')->placeholder('—'),
                Tables\Columns\TextColumn::make('account.name')->label('Cari')->placeholder('—')->limit(28),
                Tables\Columns\TextColumn::make('description')->label('Açıklama')->limit(32)->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('amount')->label('Tutar')->money('TRY')->alignEnd()->sortable()
                    ->color(fn (FinanceEntry $record) => $record->kind === 'gelir' ? 'success' : 'danger'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('kind')->label('Tür')->options(FinanceEntry::KINDS),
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
            'index' => Pages\ListFinanceEntries::route('/'),
            'create' => Pages\CreateFinanceEntry::route('/create'),
            'edit' => Pages\EditFinanceEntry::route('/{record}/edit'),
        ];
    }
}
