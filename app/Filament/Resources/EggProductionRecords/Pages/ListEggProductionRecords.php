<?php

namespace App\Filament\Resources\EggProductionRecords\Pages;

use App\Filament\Resources\EggProductionRecords\EggProductionRecordResource;
use App\Filament\Widgets\EggsOverviewWidget;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListEggProductionRecords extends ListRecords
{
    protected static string $resource = EggProductionRecordResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            EggsOverviewWidget::class
        ];
    }
}
