<?php

namespace App\Filament\Resources\VaccinationRecords\Pages;

use App\Filament\Resources\VaccinationRecords\VaccinationRecordResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVaccinationRecord extends ViewRecord
{
    protected static string $resource = VaccinationRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
