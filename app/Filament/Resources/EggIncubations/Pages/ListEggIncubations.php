<?php

namespace App\Filament\Resources\EggIncubations\Pages;

use App\Filament\Resources\EggIncubations\EggIncubationResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEggIncubations extends ListRecords
{
    protected static string $resource = EggIncubationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
