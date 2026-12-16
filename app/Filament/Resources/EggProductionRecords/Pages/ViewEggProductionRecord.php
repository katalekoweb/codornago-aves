<?php

namespace App\Filament\Resources\EggProductionRecords\Pages;

use App\Filament\Resources\EggProductionRecords\EggProductionRecordResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEggProductionRecord extends ViewRecord
{
    protected static string $resource = EggProductionRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
