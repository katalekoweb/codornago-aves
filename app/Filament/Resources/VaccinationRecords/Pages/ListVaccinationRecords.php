<?php

namespace App\Filament\Resources\VaccinationRecords\Pages;

use App\Filament\Resources\VaccinationRecords\VaccinationRecordResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVaccinationRecords extends ListRecords
{
    protected static string $resource = VaccinationRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
