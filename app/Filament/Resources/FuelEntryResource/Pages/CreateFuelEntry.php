<?php

namespace App\Filament\Resources\FuelEntryResource\Pages;

use App\Filament\Resources\FuelEntryResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFuelEntry extends CreateRecord
{
    protected static string $resource = FuelEntryResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
