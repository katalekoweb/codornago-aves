<?php

namespace App\Filament\Widgets;

use App\Models\Flock;
use App\Models\FlockDailyRecord;
use App\Models\FlockMovement;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class BirdStatsOverview extends StatsOverviewWidget
{
    public static function canView(): bool
    {
        return auth()->user()?->can('lotes:listar') ?? false;
    }

    protected function getStats(): array
    {
        $totalBirds = (int) Flock::query()->sum('current_quantity');
        $activeFlocks = Flock::query()->where('status', 'active')->count();
        $totalMortality = (int) FlockMovement::query()
            ->where('movement_type', 'mortality')
            ->sum('quantity');

        $latestDaily = FlockDailyRecord::query()
            ->orderByDesc('record_date')
            ->orderByDesc('id')
            ->first();

        return [
            Stat::make('Total de Aves Atual', number_format($totalBirds, 0, ',', '.'))
                ->description("{$activeFlocks} lote(s) ativo(s)")
                ->color('success'),

            Stat::make('Última Contagem Diária', $latestDaily ? number_format((int) $latestDaily->quantity_alive, 0, ',', '.') : '—')
                ->description($latestDaily ? 'Data: ' . $latestDaily->record_date->format('d/m/Y') : 'Sem registo diário')
                ->color('info'),

            Stat::make('Mortalidade Acumulada', number_format($totalMortality, 0, ',', '.'))
                ->description('Total registado nos movimentos')
                ->color($totalMortality > 0 ? 'danger' : 'gray'),
        ];
    }
}
