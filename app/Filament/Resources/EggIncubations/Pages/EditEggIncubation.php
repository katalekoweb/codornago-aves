<?php

namespace App\Filament\Resources\EggIncubations\Pages;

use App\Filament\Resources\EggIncubations\EggIncubationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditEggIncubation extends EditRecord
{
    protected static string $resource = EggIncubationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
