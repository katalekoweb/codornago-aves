<?php

namespace App\Filament\Resources\EggSales\Pages;

use App\Filament\Resources\EggSales\EggSaleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEggSale extends ViewRecord
{
    protected static string $resource = EggSaleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
