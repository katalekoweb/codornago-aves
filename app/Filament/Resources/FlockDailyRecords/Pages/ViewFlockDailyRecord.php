<?php

namespace App\Filament\Resources\FlockDailyRecords\Pages;

use App\Filament\Resources\FlockDailyRecords\FlockDailyRecordResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFlockDailyRecord extends ViewRecord
{
    protected static string $resource = FlockDailyRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
