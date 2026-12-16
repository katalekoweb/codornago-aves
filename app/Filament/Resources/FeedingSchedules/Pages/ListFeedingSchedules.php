<?php

namespace App\Filament\Resources\FeedingSchedules\Pages;

use App\Filament\Resources\FeedingSchedules\FeedingScheduleResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFeedingSchedules extends ListRecords
{
    protected static string $resource = FeedingScheduleResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
