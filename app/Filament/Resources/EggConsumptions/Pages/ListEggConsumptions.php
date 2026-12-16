<?php

namespace App\Filament\Resources\EggConsumptions\Pages;

use App\Filament\Resources\EggConsumptions\EggConsumptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEggConsumptions extends ListRecords
{
    protected static string $resource = EggConsumptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
