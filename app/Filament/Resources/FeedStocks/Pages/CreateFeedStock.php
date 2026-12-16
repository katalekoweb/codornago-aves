<?php

namespace App\Filament\Resources\FeedStocks\Pages;

use App\Filament\Resources\FeedStocks\FeedStockResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFeedStock extends CreateRecord
{
    protected static string $resource = FeedStockResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
