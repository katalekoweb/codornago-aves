<?php

namespace App\Filament\Resources\FlockMovements\Pages;

use App\Filament\Resources\FlockMovements\FlockMovementResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFlockMovement extends CreateRecord
{
    protected static string $resource = FlockMovementResource::class;

    protected function mutateFormDataBeforeCreate(array $data): array
    {
        $user = auth()->user();

        if ($user?->farm_id) {
            $data['farm_id'] = $user->farm_id;
        }

        $data['created_by'] = $data['created_by'] ?? auth()->id();

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
