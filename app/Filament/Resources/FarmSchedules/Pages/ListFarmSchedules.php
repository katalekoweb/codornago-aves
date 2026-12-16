<?php

namespace App\Filament\Resources\FarmSchedules\Pages;

use App\Filament\Resources\FarmSchedules\FarmScheduleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFarmSchedules extends ListRecords
{
    protected static string $resource = FarmScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
