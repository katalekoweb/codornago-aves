<?php

namespace App\Filament\Resources\FeedingSchedules\Pages;

use App\Filament\Resources\FeedingSchedules\FeedingScheduleResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFeedingSchedule extends ViewRecord
{
    protected static string $resource = FeedingScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
