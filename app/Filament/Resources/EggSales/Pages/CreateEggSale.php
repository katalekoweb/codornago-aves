<?php

namespace App\Filament\Resources\EggSales\Pages;

use App\Filament\Resources\EggSales\EggSaleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEggSale extends CreateRecord
{
    protected static string $resource = EggSaleResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
