<?php

namespace App\Filament\Resources\EggIncubations\Pages;

use App\Filament\Resources\EggIncubations\EggIncubationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateEggIncubation extends CreateRecord
{
    protected static string $resource = EggIncubationResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
