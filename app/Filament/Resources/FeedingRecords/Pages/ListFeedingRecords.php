<?php

namespace App\Filament\Resources\FeedingRecords\Pages;

use App\Filament\Resources\FeedingRecords\FeedingRecordResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFeedingRecords extends ListRecords
{
    protected static string $resource = FeedingRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
