<?php

namespace App\Filament\Resources\EggProductionRecords\Pages;

use App\Filament\Resources\EggProductionRecords\EggProductionRecordResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEggProductionRecord extends CreateRecord
{
    protected static string $resource = EggProductionRecordResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
