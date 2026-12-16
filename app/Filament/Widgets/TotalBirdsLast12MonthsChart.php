<?php

namespace App\Filament\Widgets;

use App\Models\BirdType;
use App\Models\Flock;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Filament\Widgets\ChartWidget;

class TotalBirdsLast12MonthsChart extends ChartWidget
{
    protected ?string $heading = 'Total de Aves (Últimos 12 Meses)';

    // protected ?string $description = 'Evolução mensal de aves considerando todos os tipos ou o filtro selecionado';

    // Filtro nativo no topo direito do ChartWidget
    public ?string $filter = 'last_12_months:all';

    public static function canView(): bool
    {
        return auth()->user()?->can('lotes:listar') ?? false;
    }

    /**
     * Combina Tipo de Ave e Ano/Período no select nativo do ChartWidget.
     * Formato do valor: "{periodo}:{birdTypeId|all}"
     */
    protected function getFilters(): ?array
    {
        $periods = [
            'last_12_months' => 'Últimos 12 meses',
            (string) now()->year => 'Ano ' . now()->year,
            (string) now()->subYear()->year => 'Ano ' . now()->subYear()->year,
            (string) now()->subYears(2)->year => 'Ano ' . now()->subYears(2)->year,
        ];

        $birdTypes = BirdType::query()->orderBy('name')->pluck('name', 'id');

        $options = [];

        foreach ($periods as $periodKey => $periodLabel) {
            $options["{$periodKey}:all"] = "{$periodLabel} — Todos os tipos";

            foreach ($birdTypes as $typeId => $typeName) {
                $options["{$periodKey}:{$typeId}"] = "{$periodLabel} — {$typeName}";
            }
        }

        return $options;
    }

    protected function getData(): array
    {
        [$periodKey, $birdTypeId] = explode(':', $this->filter ?? 'last_12_months:all');

        [$startDate, $endDate] = $this->resolveDateRange($periodKey);

        $query = Flock::query()
            ->whereBetween('created_at', [$startDate, $endDate]);

        if ($birdTypeId !== 'all' && filled($birdTypeId)) {
            $query->where('bird_type_id', (int) $birdTypeId);
        }

        // Agrupa por ano-mês (compatível com MySQL e PostgreSQL via Carbon)
        $flocksByMonth = $query
            ->select(['created_at', 'current_quantity'])
            ->get()
            ->groupBy(fn (Flock $flock) => Carbon::parse($flock->created_at)->format('Y-m'));

        $period = CarbonPeriod::create(
            $startDate->copy()->startOfMonth(),
            '1 month',
            $endDate->copy()->endOfMonth()
        );

        $labels = [];
        $totals = [];

        foreach ($period as $month) {
            $ymKey = $month->format('Y-m');
            $labels[] = $month->translatedFormat('M/Y');

            $monthTotal = isset($flocksByMonth[$ymKey])
                ? (int) $flocksByMonth[$ymKey]->sum('current_quantity')
                : 0;

            $totals[] = $monthTotal;
        }

        return [
            'datasets' => [
                [
                    'label' => 'Total de Aves',
                    'data' => $totals,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line'; // Pode trocar para 'bar' se preferir barras mensais
    }

    /**
     * @return array{0: Carbon, 1: Carbon}
     */
    private function resolveDateRange(string $periodKey): array
    {
        if ($periodKey === 'last_12_months') {
            $start = now()->subMonths(11)->startOfMonth();
            $end = now()->endOfMonth();

            return [$start, $end];
        }

        $year = (int) $periodKey;
        $start = Carbon::create($year, 1, 1)->startOfDay();
        $end = Carbon::create($year, 12, 31)->endOfDay();

        return [$start, $end];
    }
}
