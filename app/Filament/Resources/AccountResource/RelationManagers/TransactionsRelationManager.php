<?php

namespace App\Filament\Resources\AccountResource\RelationManagers;

use App\Models\AccountTransaction;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables;
use Filament\Tables\Table;

class TransactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'transactions';

    protected static ?string $title = 'Cari hareketleri';

    protected static ?string $modelLabel = 'Hareket';

    protected function typeOptions(): array
    {
        $keys = $this->getOwnerRecord()->type === 'musteri' ? ['hizmet', 'tahsilat'] : ['alim', 'odeme'];

        return array_intersect_key(AccountTransaction::TYPES, array_flip($keys));
    }

    public function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\DatePicker::make('date')->label('Tarih')->required()->default(now())->native(false)->displayFormat('d.m.Y'),
            Forms\Components\Select::make('type')->label('İşlem')->options($this->typeOptions())->required()->native(false),
            Forms\Components\TextInput::make('amount')->label('Tutar')->numeric()->prefix('₺')->required()->minValue(0),
            Forms\Components\TextInput::make('description')->label('Açıklama'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('date')->label('Tarih')->date('d.m.Y')->sortable(),
                Tables\Columns\TextColumn::make('type')->label('İşlem')->badge()
                    ->formatStateUsing(fn (string $state) => AccountTransaction::TYPES[$state] ?? $state)
                    ->color(fn (string $state) => in_array($state, ['hizmet', 'alim']) ? 'warning' : 'success'),
                Tables\Columns\TextColumn::make('description')->label('Açıklama')->wrap(),
                Tables\Columns\TextColumn::make('amount')->label('Tutar')->money('TRY')->alignEnd(),
            ])
            ->defaultSort('date', 'desc')
            ->headerActions([Tables\Actions\CreateAction::make()])
            ->actions([Tables\Actions\EditAction::make(), Tables\Actions\DeleteAction::make()]);
    }
}
