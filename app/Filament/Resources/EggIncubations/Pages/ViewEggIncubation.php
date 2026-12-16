<?php

namespace App\Filament\Resources\EggIncubations\Pages;

use App\Filament\Resources\EggIncubations\EggIncubationResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEggIncubation extends ViewRecord
{
    protected static string $resource = EggIncubationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()
                ->visible(fn(): bool => static::getResource()::canEdit($this->getRecord())),
            DeleteAction::make()
                ->visible(fn(): bool => static::getResource()::canDelete($this->getRecord())),
        ];
    }
}
