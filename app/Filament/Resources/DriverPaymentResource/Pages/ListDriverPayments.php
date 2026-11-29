<?php

namespace App\Filament\Resources\DriverPaymentResource\Pages;

use App\Filament\Resources\DriverPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListDriverPayments extends ListRecords
{
    protected static string $resource = DriverPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\CreateAction::make()];
    }
}
