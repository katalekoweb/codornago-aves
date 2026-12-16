<?php

namespace App\Filament\Widgets;

use App\Models\FeedingRecord;
use App\Models\FeedingSchedule;
use App\Models\FeedStock;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FeedingOverviewStatsWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    public static function canView(): bool
    {
        return auth()->user()?->can('alimentacao:listar')
            || auth()->user()?->can('stock_racao:listar');
    }

    protected function getStats(): array
    {
        $today = now()->toDateString();
        $monthStart = now()->startOfMonth();

        // 1. Consumo real hoje vs. planeado ativo hoje
        $consumedToday = (float) FeedingRecord::query()
            ->whereDate('fed_at', $today)
            ->sum('quantity_kg');

        $plannedToday = (float) FeedingSchedule::query()
            ->where('is_active', true)
            ->whereDate('starts_on', '<=', $today)
            ->where(function ($query) use ($today) {
                $query->whereNull('ends_on')
                    ->orWhereDate('ends_on', '>=', $today);
            })
            ->sum('planned_quantity_kg');

        $variancePct = $plannedToday > 0
            ? (($consumedToday - $plannedToday) / $plannedToday) * 100
            : null;

        $varianceDescription = $plannedToday > 0
            ? sprintf(
                'Planeado hoje: %s kg (%s%s%%)',
                number_format($plannedToday, 2, ',', '.'),
                $variancePct >= 0 ? '+' : '',
                number_format($variancePct, 1, ',', '.')
            )
            : 'Sem horários ativos planeados para hoje';

        $varianceColor = match (true) {
            $variancePct === null => 'gray',
            abs($variancePct) <= 10 => 'success',
            $variancePct > 10 => 'warning',
            default => 'info',
        };

        // 2. Stocks críticos (abaixo do mínimo ou esgotados)
        $criticalStocksCount = FeedStock::query()
            ->whereColumn('quantity_kg', '<=', 'minimum_quantity_kg')
            ->count();

        $outOfStockCount = FeedStock::query()
            ->where('quantity_kg', '<=', 0)
            ->count();

        // 3. Custo estimado no mês atual (quantity_kg * feed.unit_price_per_kg)
        $monthlyCost = (float) FeedingRecord::query()
            ->join('feeds', 'feeding_records.feed_id', '=', 'feeds.id')
            ->where('feeding_records.fed_at', '>=', $monthStart)
            ->selectRaw('COALESCE(SUM(feeding_records.quantity_kg * COALESCE(feeds.unit_price_per_kg, 0)), 0) as total_cost')
            ->value('total_cost');

        return [
            Stat::make('Consumo de Ração Hoje', number_format($consumedToday, 2, ',', '.') . ' kg')
                ->description($varianceDescription)
                ->color($varianceColor),

            Stat::make('Stocks Críticos / Esgotados', (string) $criticalStocksCount)
                ->description($outOfStockCount > 0
                    ? "{$outOfStockCount} esgotado(s) — repor urgência"
                    : 'Abaixo ou no limite mínimo')
                ->color($outOfStockCount > 0 ? 'danger' : ($criticalStocksCount > 0 ? 'warning' : 'success')),

            Stat::make('Custo Estimado (Mês)', number_format($monthlyCost, 2, ',', '.') . ' Kz')
                ->description('Acumulado desde ' . $monthStart->format('d/m/Y'))
                ->color('primary'),
        ];
    }
}
