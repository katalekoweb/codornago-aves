<?php

namespace App\Filament\Resources\SaasSettings\Pages;

use App\Filament\Resources\SaasSettings\SaasSettingResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListSaasSettings extends ListRecords
{
    protected static string $resource = SaasSettingResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    public function mount(): void
    {
        parent::mount();

        $setting = \App\Models\SaasSetting::current();
        $this->redirect(static::getResource()::getUrl('edit', ['record' => $setting]), navigate: true);
    }
}
