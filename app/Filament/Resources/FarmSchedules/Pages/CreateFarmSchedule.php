<?php

namespace App\Filament\Resources\FarmSchedules\Pages;

use App\Filament\Resources\FarmSchedules\FarmScheduleResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFarmSchedule extends CreateRecord
{
    protected static string $resource = FarmScheduleResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
