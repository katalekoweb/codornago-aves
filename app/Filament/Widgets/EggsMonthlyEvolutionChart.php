<?php

namespace App\Filament\Widgets;

use App\Models\EggConsumption;
use App\Models\EggIncubation;
use App\Models\EggProductionRecord;
use App\Models\EggSale;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class EggsMonthlyEvolutionChart extends ChartWidget
{
    protected ?string $heading = 'Evolução Mensal de Ovos';

    protected ?string $description = 'Comparativo anual entre produção aproveitável, vendas, consumo e incubação';

    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public ?string $filter = null;

    public function mount(): void
    {
        $this->filter = (string) now()->year;
    }

    protected function getFilters(): ?array
    {
        $currentYear = now()->year;

        return [
            (string) $currentYear => (string) $currentYear,
            (string) ($currentYear - 1) => (string) ($currentYear - 1),
            (string) ($currentYear - 2) => (string) ($currentYear - 2),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }

    protected function getData(): array
    {
        $year = (int) ($this->filter ?? now()->year);

        $producedByMonth = $this->monthlyTotals(
            EggProductionRecord::query()->whereYear('production_date', $year),
            'production_date',
            'SUM(eggs_collected - broken_eggs - rejected_eggs)'
        );

        $soldByMonth = $this->monthlyTotals(
            EggSale::query()->whereYear('sale_date', $year),
            'sale_date',
            'SUM(quantity_sold)'
        );

        $consumedByMonth = $this->monthlyTotals(
            EggConsumption::query()->whereYear('consumption_date', $year),
            'consumption_date',
            'SUM(quantity_consumed)'
        );

        $incubatedByMonth = $this->monthlyTotals(
            EggIncubation::query()->whereYear('incubation_start_date', $year),
            'incubation_start_date',
            'SUM(eggs_incubated)'
        );

        return [
            'datasets' => [
                [
                    'label' => 'Produção Aproveitável',
                    'data' => $producedByMonth,
                    'borderColor' => '#16a34a',
                    'backgroundColor' => 'rgba(22, 163, 74, 0.15)',
                    'fill' => true,
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Vendidos',
                    'data' => $soldByMonth,
                    'borderColor' => '#2563eb',
                    'backgroundColor' => 'rgba(37, 99, 235, 0.12)',
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Consumidos',
                    'data' => $consumedByMonth,
                    'borderColor' => '#d97706',
                    'backgroundColor' => 'rgba(217, 119, 6, 0.12)',
                    'tension' => 0.3,
                ],
                [
                    'label' => 'Incubados',
                    'data' => $incubatedByMonth,
                    'borderColor' => '#dc2626',
                    'backgroundColor' => 'rgba(220, 38, 38, 0.12)',
                    'tension' => 0.3,
                ],
            ],
            'labels' => [
                'Jan', 'Fev', 'Mar', 'Abr', 'Mai', 'Jun',
                'Jul', 'Ago', 'Set', 'Out', 'Nov', 'Dez',
            ],
        ];
    }

    /**
     * Agrega totais mensais (1..12) compatível com MySQL, PostgreSQL e SQLite.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<\Illuminate\Database\Eloquent\Model>  $query
     * @return array<int, int>
     */
    private function monthlyTotals($query, string $dateColumn, string $aggregateExpression): array
    {
        $driver = DB::connection()->getDriverName();

        $monthExpression = match ($driver) {
            'pgsql' => "EXTRACT(MONTH FROM {$dateColumn})",
            'sqlite' => "CAST(strftime('%m', {$dateColumn}) AS INTEGER)",
            default => "MONTH({$dateColumn})",
        };

        $rows = $query
            ->selectRaw("{$monthExpression} as month_num, COALESCE({$aggregateExpression}, 0) as total")
            ->groupBy('month_num')
            ->pluck('total', 'month_num');

        $series = [];

        for ($month = 1; $month <= 12; $month++) {
            $series[] = (int) ($rows[$month] ?? 0);
        }

        return $series;
    }

    public static function canView(): bool
    {
        $user = auth()->user();

        return ($user?->can('producao_ovos:listar') ?? false)
            || ($user?->can('vendas_ovos:listar') ?? false);
    }
}
