<?php

namespace App\Filament\Resources\FeedingRecords\Pages;

use App\Filament\Resources\FeedingRecords\FeedingRecordResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFeedingRecord extends CreateRecord
{
    protected static string $resource = FeedingRecordResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
