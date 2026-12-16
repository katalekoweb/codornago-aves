<?php

namespace App\Filament\Resources\FeedingRecords\Pages;

use App\Filament\Resources\FeedingRecords\FeedingRecordResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFeedingRecord extends EditRecord
{
    protected static string $resource = FeedingRecordResource::class;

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
