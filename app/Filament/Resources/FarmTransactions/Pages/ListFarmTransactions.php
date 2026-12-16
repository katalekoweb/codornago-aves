<?php

namespace App\Filament\Resources\FarmTransactions\Pages;

use App\Filament\Resources\FarmTransactions\FarmTransactionResource;
use App\Filament\Widgets\FinanceMonthlyChart;
use App\Filament\Widgets\FinanceOverviewWidget;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Override;

class ListFarmTransactions extends ListRecords
{
    protected static string $resource = FarmTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }

    protected function getHeaderWidgets(): array
    {
        return [
            FinanceOverviewWidget::class,
            \App\Filament\Widgets\FinancePeriodsSummaryWidget::class,
        ];
    }

    #[Override]
    protected function getFooterWidgets(): array
    {
        return [
            FinanceMonthlyChart::class,
        ];
    }
}
