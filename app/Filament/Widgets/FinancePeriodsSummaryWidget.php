<?php

namespace App\Filament\Widgets;

use App\Models\Country;
use App\Models\FarmTransaction;
use Carbon\Carbon;
use Filament\Widgets\Widget;

class FinancePeriodsSummaryWidget extends Widget
{
    protected string $view = 'filament.widgets.finance-periods-summary';

    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    private function resolveCountry(): ?Country
    {
        $user = auth()->user();
        $farm = $user?->currentFarm ?? $user?->farm ?? null;

        if ($farm?->country) {
            return $farm->country;
        }

        return FarmTransaction::query()
            ->with('farm.country')
            ->first()
            ?->farm
            ?->country;
    }

    private function formatMoney(float $amount, ?Country $country): string
    {
        $decimals = (int) ($country?->currency_decimal_places ?? 2);
        $symbol = trim((string) ($country?->currency_symbol ?? ''));
        $formatted = number_format($amount, $decimals, ',', ' ');

        return $symbol !== '' ? "{$symbol} {$formatted}" : $formatted;
    }

    /**
     * @return array{income: float, expense: float, balance: float}
     */
    private function totalsBetween(Carbon $start, Carbon $end): array
    {
        $income = (float) FarmTransaction::query()
            ->where('type', 'income')
            ->where('status', 'paid')
            ->whereBetween('transaction_at', [$start, $end])
            ->sum('amount');

        $expense = (float) FarmTransaction::query()
            ->where('type', 'expense')
            ->where('status', 'paid')
            ->whereBetween('transaction_at', [$start, $end])
            ->sum('amount');

        return [
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function getPeriodsData(): array
    {
        $now = now();
        $country = $this->resolveCountry();

        $periods = [
            'Hoje' => [
                $now->copy()->startOfDay(),
                $now->copy()->endOfDay(),
            ],
            'Ontem' => [
                $now->copy()->subDay()->startOfDay(),
                $now->copy()->subDay()->endOfDay(),
            ],
            'Esta semana' => [
                $now->copy()->startOfWeek(),
                $now->copy()->endOfWeek(),
            ],
            'Este mês' => [
                $now->copy()->startOfMonth(),
                $now->copy()->endOfMonth(),
            ],
            'Mês passado' => [
                $now->copy()->subMonthNoOverflow()->startOfMonth(),
                $now->copy()->subMonthNoOverflow()->endOfMonth(),
            ],
            'Este ano' => [
                $now->copy()->startOfYear(),
                $now->copy()->endOfYear(),
            ],
            'Ano passado' => [
                $now->copy()->subYear()->startOfYear(),
                $now->copy()->subYear()->endOfYear(),
            ],
        ];

        $rows = [];

        foreach ($periods as $label => [$start, $end]) {
            $totals = $this->totalsBetween($start, $end);

            $rows[] = [
                'label' => $label,
                'income' => $this->formatMoney($totals['income'], $country),
                'expense' => $this->formatMoney($totals['expense'], $country),
                'balance' => $this->formatMoney($totals['balance'], $country),
                'is_positive' => $totals['balance'] >= 0,
            ];
        }

        return $rows;
    }

    public static function canView(): bool
    {
        return auth()->user()?->can('transacoes:listar') ?? false;
    }
}
