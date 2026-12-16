<?php

namespace App\Filament\Resources\SaasSettings\Pages;

use App\Filament\Resources\SaasSettings\SaasSettingResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditSaasSetting extends EditRecord
{
    protected static string $resource = SaasSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
