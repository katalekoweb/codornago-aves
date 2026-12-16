<?php

namespace App\Filament\Resources\FeedingRecords\Pages;

use App\Filament\Resources\FeedingRecords\FeedingRecordResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFeedingRecord extends ViewRecord
{
    protected static string $resource = FeedingRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
