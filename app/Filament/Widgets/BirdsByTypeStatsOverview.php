<?php

namespace App\Filament\Widgets;

use App\Models\Flock;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BirdsByTypeStatsOverview extends StatsOverviewWidget
{
    protected int|string|array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->can('lotes:listar') ?? false;
    }

    protected function getStats(): array
    {
        $rows = Flock::query()
            ->join('bird_types', 'flocks.bird_type_id', '=', 'bird_types.id')
            ->selectRaw('bird_types.name as type_name, COALESCE(SUM(flocks.current_quantity), 0) as total_birds, COUNT(flocks.id) as flocks_count')
            ->groupBy('bird_types.id', 'bird_types.name')
            ->orderByDesc('total_birds')
            ->get();

        if ($rows->isEmpty()) {
            return [
                Stat::make('Aves por Tipo', '0')
                    ->description('Sem lotes registados')
                    ->color('gray'),
            ];
        }

        return $rows->map(function ($row): Stat {
            $total = (int) $row->total_birds;
            $flocksCount = (int) $row->flocks_count;

            return Stat::make($row->type_name, number_format($total, 0, ',', '.'))
                ->description("{$flocksCount} " . ($flocksCount === 1 ? 'lote' : 'lotes'))
                ->color($total > 0 ? 'success' : 'gray');
        })->all();
    }
}
