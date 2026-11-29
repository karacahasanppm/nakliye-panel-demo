<?php

namespace App\Filament\Resources;

use App\Filament\Resources\AccountResource\Pages;
use App\Filament\Resources\AccountResource\RelationManagers\TransactionsRelationManager;
use App\Models\Account;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class AccountResource extends Resource
{
    protected static ?string $model = Account::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationGroup = 'Cari';

    protected static ?string $modelLabel = 'Cari';

    protected static ?string $pluralModelLabel = 'Cariler';

    protected static ?int $navigationSort = 1;

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Section::make()->columns(2)->schema([
                Forms\Components\TextInput::make('name')->label('Firma / kişi adı')->required()->maxLength(255),
                Forms\Components\Select::make('type')->label('Cari tipi')->options(Account::TYPES)->required()->native(false),
                Forms\Components\TextInput::make('contact_person')->label('Yetkili'),
                Forms\Components\TextInput::make('phone')->label('Telefon')->tel(),
                Forms\Components\TextInput::make('city')->label('Şehir'),
                Forms\Components\Textarea::make('notes')->label('Notlar')->columnSpanFull(),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query) => $query
                ->withSum(['transactions as hizmet_sum' => fn ($q) => $q->where('type', 'hizmet')], 'amount')
                ->withSum(['transactions as tahsilat_sum' => fn ($q) => $q->where('type', 'tahsilat')], 'amount')
                ->withSum(['transactions as alim_sum' => fn ($q) => $q->where('type', 'alim')], 'amount')
                ->withSum(['transactions as odeme_sum' => fn ($q) => $q->where('type', 'odeme')], 'amount'))
            ->columns([
                Tables\Columns\TextColumn::make('name')->label('Cari')->searchable()->sortable()->weight('medium'),
                Tables\Columns\TextColumn::make('type')->label('Tip')->badge()
                    ->formatStateUsing(fn (string $state) => Account::TYPES[$state] ?? $state)
                    ->color(fn (string $state) => $state === 'musteri' ? 'info' : 'gray'),
                Tables\Columns\TextColumn::make('contact_person')->label('Yetkili')->toggleable(),
                Tables\Columns\TextColumn::make('phone')->label('Telefon')->toggleable(),
                Tables\Columns\TextColumn::make('city')->label('Şehir')->toggleable(),
                Tables\Columns\TextColumn::make('bakiye')->label('Bakiye')
                    ->state(fn (Account $record) => $record->type === 'musteri'
                        ? (float) $record->hizmet_sum - (float) $record->tahsilat_sum
                        : (float) $record->alim_sum - (float) $record->odeme_sum)
                    ->money('TRY')
                    ->description(fn (Account $record) => $record->type === 'musteri' ? 'Alacağımız' : 'Borcumuz')
                    ->color(fn ($state) => $state > 0 ? 'warning' : 'success'),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('type')->label('Cari tipi')->options(Account::TYPES),
            ])
            ->actions([Tables\Actions\EditAction::make()])
            ->bulkActions([Tables\Actions\BulkActionGroup::make([Tables\Actions\DeleteBulkAction::make()])])
            ->defaultSort('name');
    }

    public static function getRelations(): array
    {
        return [TransactionsRelationManager::class];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListAccounts::route('/'),
            'create' => Pages\CreateAccount::route('/create'),
            'edit' => Pages\EditAccount::route('/{record}/edit'),
        ];
    }
}
