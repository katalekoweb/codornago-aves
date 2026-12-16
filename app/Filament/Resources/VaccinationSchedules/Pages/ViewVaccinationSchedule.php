<?php

namespace App\Filament\Resources\VaccinationSchedules\Pages;

use App\Filament\Resources\VaccinationSchedules\VaccinationScheduleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewVaccinationSchedule extends ViewRecord
{
    protected static string $resource = VaccinationScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
