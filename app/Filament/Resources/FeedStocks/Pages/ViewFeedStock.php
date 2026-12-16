<?php

namespace App\Filament\Resources\FeedStocks\Pages;

use App\Filament\Resources\FeedStocks\FeedStockResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFeedStock extends ViewRecord
{
    protected static string $resource = FeedStockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
