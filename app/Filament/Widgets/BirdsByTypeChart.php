<?php

namespace App\Filament\Widgets;

use App\Models\Flock;
use Filament\Widgets\ChartWidget;

class BirdsByTypeChart extends ChartWidget
{
    protected ?string $heading = 'Aves por Tipo de Ave';

    protected ?string $description = 'Quantidade atual de aves agrupada por espécie/linhagem';

    public static function canView(): bool
    {
        return auth()->user()?->can('lotes:listar') ?? false;
    }

    protected function getData(): array
    {
        $rows = Flock::query()
            ->join('bird_types', 'flocks.bird_type_id', '=', 'bird_types.id')
            ->selectRaw('bird_types.name as type_name, COALESCE(SUM(flocks.current_quantity), 0) as total_birds')
            ->groupBy('bird_types.id', 'bird_types.name')
            ->orderByDesc('total_birds')
            ->get();

        return [
            'datasets' => [
                [
                    'label' => 'Aves Atuais',
                    'data' => $rows->pluck('total_birds')->map(fn ($v) => (int) $v)->all(),
                ],
            ],
            'labels' => $rows->pluck('type_name')->all(),
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
