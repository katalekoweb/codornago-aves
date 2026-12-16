<?php

namespace App\Filament\Resources\FarmSchedules\Pages;

use App\Filament\Resources\FarmSchedules\FarmScheduleResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFarmSchedule extends EditRecord
{
    protected static string $resource = FarmScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
