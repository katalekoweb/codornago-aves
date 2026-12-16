<?php

namespace App\Filament\Resources\VaccinationRecords\Pages;

use App\Filament\Resources\VaccinationRecords\VaccinationRecordResource;
use Filament\Resources\Pages\CreateRecord;

class CreateVaccinationRecord extends CreateRecord
{
    protected static string $resource = VaccinationRecordResource::class;

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}
