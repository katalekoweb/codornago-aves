<?php

namespace App\Filament\Resources\BirdTypes\Pages;

use App\Filament\Resources\BirdTypes\BirdTypeResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewBirdType extends ViewRecord
{
    protected static string $resource = BirdTypeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
