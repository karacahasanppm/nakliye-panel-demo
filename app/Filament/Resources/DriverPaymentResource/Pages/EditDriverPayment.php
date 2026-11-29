<?php

namespace App\Filament\Resources\DriverPaymentResource\Pages;

use App\Filament\Resources\DriverPaymentResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditDriverPayment extends EditRecord
{
    protected static string $resource = DriverPaymentResource::class;

    protected function getHeaderActions(): array
    {
        return [Actions\DeleteAction::make()];
    }
}
