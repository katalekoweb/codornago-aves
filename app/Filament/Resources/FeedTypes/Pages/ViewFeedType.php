<?php

namespace App\Filament\Resources\FeedTypes\Pages;

use App\Filament\Resources\FeedTypes\FeedTypeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFeedType extends ViewRecord
{
    protected static string $resource = FeedTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
