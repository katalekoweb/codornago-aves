<?php

namespace App\Filament\Resources\BirdTypes\Pages;

use App\Filament\Resources\BirdTypes\BirdTypeResource;
use Filament\Resources\Pages\CreateRecord;

class CreateBirdType extends CreateRecord
{
    protected static string $resource = BirdTypeResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
