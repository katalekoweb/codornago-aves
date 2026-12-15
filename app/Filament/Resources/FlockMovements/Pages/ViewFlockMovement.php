<?php

namespace App\Filament\Resources\FlockMovements\Pages;

use App\Filament\Resources\FlockMovements\FlockMovementResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewFlockMovement extends ViewRecord
{
    protected static string $resource = FlockMovementResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
