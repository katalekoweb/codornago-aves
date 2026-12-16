<?php

namespace App\Filament\Widgets;

use App\Models\FarmTransaction;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class FinanceMonthlyChart extends ChartWidget
{
    protected ?string $heading = 'Evolução Financeira Mensal';

    protected ?string $description = 'Comparativo mensal de receitas, despesas e saldo líquido (transações pagas)';

    protected static ?int $sort = 2;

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
        return 'bar';
    }

    protected function getData(): array
    {
        $year = (int) ($this->filter ?? now()->year);

        $incomeByMonth = $this->monthlyTotals($year, 'income');
        $expenseByMonth = $this->monthlyTotals($year, 'expense');

        $netByMonth = [];
        for ($i = 0; $i < 12; $i++) {
            $netByMonth[] = round($incomeByMonth[$i] - $expenseByMonth[$i], 2);
        }

        return [
            'datasets' => [
                [
                    'label' => 'Receitas',
                    'data' => $incomeByMonth,
                    'backgroundColor' => 'rgba(22, 163, 74, 0.75)',
                    'borderColor' => '#16a34a',
                    'borderWidth' => 1,
                ],
                [
                    'label' => 'Despesas',
                    'data' => $expenseByMonth,
                    'backgroundColor' => 'rgba(220, 38, 38, 0.75)',
                    'borderColor' => '#dc2626',
                    'borderWidth' => 1,
                ],
                [
                    'type' => 'line',
                    'label' => 'Saldo Líquido',
                    'data' => $netByMonth,
                    'borderColor' => '#2563eb',
                    'backgroundColor' => 'rgba(37, 99, 235, 0.15)',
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
     * @return array<int, float>
     */
    private function monthlyTotals(int $year, string $type): array
    {
        $driver = DB::connection()->getDriverName();

        $monthExpression = match ($driver) {
            'pgsql' => 'EXTRACT(MONTH FROM transaction_at)',
            'sqlite' => "CAST(strftime('%m', transaction_at) AS INTEGER)",
            default => 'MONTH(transaction_at)',
        };

        $rows = FarmTransaction::query()
            ->where('type', $type)
            ->where('status', 'paid')
            ->whereYear('transaction_at', $year)
            ->selectRaw("{$monthExpression} as month_num, COALESCE(SUM(amount), 0) as total")
            ->groupBy('month_num')
            ->pluck('total', 'month_num');

        $series = [];

        for ($month = 1; $month <= 12; $month++) {
            $series[] = round((float) ($rows[$month] ?? 0), 2);
        }

        return $series;
    }

    public static function canView(): bool
    {
        return auth()->user()?->can('transacoes:listar') ?? false;
    }
}
