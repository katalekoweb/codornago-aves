<?php

namespace App\Filament\Widgets;

use App\Models\EggConsumption;
use App\Models\EggIncubation;
use App\Models\EggProductionRecord;
use App\Models\EggSale;
use App\Support\EggStock;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class EggsOverviewWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 4;

    protected function getStats(): array
    {
        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        $prevStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $prevEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();

        // 1. Stock disponível atual
        $availableStock = EggStock::available();

        // 2. Produção aproveitável no mês vs mês anterior
        $producedThisMonth = (int) EggProductionRecord::query()
            ->whereBetween('production_date', [$startOfMonth, $endOfMonth])
            ->selectRaw('COALESCE(SUM(eggs_collected - broken_eggs - rejected_eggs), 0) as total')
            ->value('total');

        $producedLastMonth = (int) EggProductionRecord::query()
            ->whereBetween('production_date', [$prevStart, $prevEnd])
            ->selectRaw('COALESCE(SUM(eggs_collected - broken_eggs - rejected_eggs), 0) as total')
            ->value('total');

        $productionDiff = $producedLastMonth > 0
            ? round((($producedThisMonth - $producedLastMonth) / $producedLastMonth) * 100, 1)
            : null;

        // 3. Vendas do mês (quantidade e receita)
        $salesQuery = EggSale::query()
            ->whereBetween('sale_date', [$startOfMonth, $endOfMonth]);

        $soldEggsMonth = (int) (clone $salesQuery)->sum('quantity_sold');
        $revenueMonth = (float) (clone $salesQuery)->sum('total_amount');

        $sampleSale = (clone $salesQuery)->with('farm.country')->first()
            ?? EggSale::query()->with('farm.country')->first();

        $country = $sampleSale?->farm?->country;
        $symbol = trim((string) ($country?->currency_symbol ?? ''));
        $decimals = (int) ($country?->currency_decimal_places ?? 2);
        $formattedRevenue = ($symbol !== '' ? "{$symbol} " : '') . number_format($revenueMonth, $decimals, ',', ' ');

        // 4. Consumo e incubação no mês
        $consumedMonth = (int) EggConsumption::query()
            ->whereBetween('consumption_date', [$startOfMonth, $endOfMonth])
            ->sum('quantity_consumed');

        $incubatedMonth = (int) EggIncubation::query()
            ->whereBetween('incubation_start_date', [$startOfMonth, $endOfMonth])
            ->sum('eggs_incubated');

        return [
            Stat::make('Stock Disponível', number_format($availableStock, 0, ',', ' ') . ' ovos')
                ->description('Saldo pronto para venda, consumo ou incubação')
                ->descriptionIcon(Heroicon::OutlinedArchiveBox)
                ->color($availableStock > 0 ? 'success' : 'danger'),

            Stat::make('Produção Aproveitável (Mês)', number_format($producedThisMonth, 0, ',', ' ') . ' ovos')
                ->description(
                    $productionDiff !== null
                        ? ($productionDiff >= 0 ? "+{$productionDiff}% face ao mês anterior" : "{$productionDiff}% face ao mês anterior")
                        : 'Sem registo no mês anterior'
                )
                ->descriptionIcon($productionDiff !== null && $productionDiff < 0 ? Heroicon::OutlinedArrowTrendingDown : Heroicon::OutlinedArrowTrendingUp)
                ->color($productionDiff !== null && $productionDiff < 0 ? 'warning' : 'success'),

            Stat::make('Vendas do Mês', number_format($soldEggsMonth, 0, ',', ' ') . ' ovos')
                ->description("Faturação: {$formattedRevenue}")
                ->descriptionIcon(Heroicon::OutlinedBanknotes)
                ->color('primary'),

            Stat::make('Consumo & Incubação (Mês)', number_format($consumedMonth + $incubatedMonth, 0, ',', ' ') . ' ovos')
                ->description("Consumo: {$consumedMonth} | Incubados: {$incubatedMonth}")
                ->descriptionIcon(Heroicon::OutlinedFire)
                ->color('info'),
        ];
    }
}
