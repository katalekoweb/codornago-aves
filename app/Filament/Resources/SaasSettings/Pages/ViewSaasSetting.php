<?php

namespace App\Filament\Resources\SaasSettings\Pages;

use App\Filament\Resources\SaasSettings\SaasSettingResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewSaasSetting extends ViewRecord
{
    protected static string $resource = SaasSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
