<?php

namespace App\Filament\Resources\FlockDailyRecords\Pages;

use App\Filament\Resources\FlockDailyRecords\FlockDailyRecordResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditFlockDailyRecord extends EditRecord
{
    protected static string $resource = FlockDailyRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function mutateFormDataBeforeSave(array $data): array
    {
        $user = auth()->user();

        if ($user?->farm_id) {
            $data['farm_id'] = $user->farm_id;
        }

        return $data;
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
