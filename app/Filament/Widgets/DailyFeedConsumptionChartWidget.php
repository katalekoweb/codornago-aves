<?php

namespace App\Filament\Widgets;

use App\Models\FeedingRecord;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class DailyFeedConsumptionChartWidget extends ChartWidget
{
    protected ?string $heading = 'Consumo Diário de Ração (Últimos 14 Dias)';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    public static function canView(): bool
    {
        return auth()->user()?->can('alimentacao:listar') ?? false;
    }

    protected function getData(): array
    {
        $days = collect(range(13, 0))->map(fn (int $daysAgo) => now()->subDays($daysAgo)->startOfDay());

        $totalsByDate = FeedingRecord::query()
            ->where('fed_at', '>=', $days->first())
            ->selectRaw('DATE(fed_at) as day, SUM(quantity_kg) as total_kg')
            ->groupBy('day')
            ->pluck('total_kg', 'day');

        return [
            'datasets' => [
                [
                    'label' => 'Consumido (kg)',
                    'data' => $days->map(
                        fn (Carbon $date): float => round((float) ($totalsByDate[$date->toDateString()] ?? 0), 2)
                    )->all(),
                ],
            ],
            'labels' => $days->map(fn (Carbon $date): string => $date->format('d/m'))->all(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
