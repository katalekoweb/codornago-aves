<?php

namespace App\Filament\Resources\EggConsumptions\Pages;

use App\Filament\Resources\EggConsumptions\EggConsumptionResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEggConsumption extends ViewRecord
{
    protected static string $resource = EggConsumptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
