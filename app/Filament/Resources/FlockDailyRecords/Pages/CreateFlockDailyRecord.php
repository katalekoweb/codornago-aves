<?php

namespace App\Filament\Resources\FlockDailyRecords\Pages;

use App\Filament\Resources\FlockDailyRecords\FlockDailyRecordResource;
use Filament\Resources\Pages\CreateRecord;

class CreateFlockDailyRecord extends CreateRecord
{
    protected static string $resource = FlockDailyRecordResource::class;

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
