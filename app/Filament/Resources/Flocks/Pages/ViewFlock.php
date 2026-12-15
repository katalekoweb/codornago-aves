<?php

namespace App\Filament\Resources\Flocks\Pages;

use App\Filament\Resources\Flocks\FlockResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFlock extends ViewRecord
{
    protected static string $resource = FlockResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
