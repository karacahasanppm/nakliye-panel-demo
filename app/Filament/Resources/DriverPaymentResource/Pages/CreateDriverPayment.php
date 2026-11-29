<?php

namespace App\Filament\Resources\DriverPaymentResource\Pages;

use App\Filament\Resources\DriverPaymentResource;
use Filament\Resources\Pages\CreateRecord;

class CreateDriverPayment extends CreateRecord
{
    protected static string $resource = DriverPaymentResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
