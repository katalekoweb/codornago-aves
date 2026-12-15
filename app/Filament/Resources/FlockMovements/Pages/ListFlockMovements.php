<?php

namespace App\Filament\Resources\FlockMovements\Pages;

use App\Filament\Resources\FlockMovements\FlockMovementResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListFlockMovements extends ListRecords
{
    protected static string $resource = FlockMovementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
