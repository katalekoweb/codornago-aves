<?php

namespace App\Filament\Resources\EggProductionRecords\Pages;

use App\Filament\Resources\EggProductionRecords\EggProductionRecordResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditEggProductionRecord extends EditRecord
{
    protected static string $resource = EggProductionRecordResource::class;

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
