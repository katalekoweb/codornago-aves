<?php

namespace App\Filament\Resources\FarmSchedules\Pages;

use App\Filament\Resources\FarmSchedules\FarmScheduleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFarmSchedule extends ViewRecord
{
    protected static string $resource = FarmScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
