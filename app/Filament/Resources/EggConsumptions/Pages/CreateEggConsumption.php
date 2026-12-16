<?php

namespace App\Filament\Resources\EggConsumptions\Pages;

use App\Filament\Resources\EggConsumptions\EggConsumptionResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEggConsumption extends CreateRecord
{
    protected static string $resource = EggConsumptionResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
