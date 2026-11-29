<?php

namespace App\Filament\Resources\FuelEntryResource\Pages;

use App\Filament\Resources\FuelEntryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditFuelEntry extends EditRecord
{
    protected static string $resource = FuelEntryResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
