<?php

namespace App\Filament\Widgets;

use App\Models\Country;
use App\Models\FarmTransaction;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinanceOverviewWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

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

    protected function getStats(): array
    {
        $country = $this->resolveCountry();

        $now = now();
        $startOfMonth = $now->copy()->startOfMonth();
        $endOfMonth = $now->copy()->endOfMonth();

        $prevStart = $now->copy()->subMonthNoOverflow()->startOfMonth();
        $prevEnd = $now->copy()->subMonthNoOverflow()->endOfMonth();

        // Receitas pagas no mês atual vs anterior
        $incomeMonth = (float) FarmTransaction::query()
            ->where('type', 'income')
            ->where('status', 'paid')
            ->whereBetween('transaction_at', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $incomePrevMonth = (float) FarmTransaction::query()
            ->where('type', 'income')
            ->where('status', 'paid')
            ->whereBetween('transaction_at', [$prevStart, $prevEnd])
            ->sum('amount');

        $incomeDiff = $incomePrevMonth > 0
            ? round((($incomeMonth - $incomePrevMonth) / $incomePrevMonth) * 100, 1)
            : null;

        // Despesas pagas no mês atual vs anterior
        $expenseMonth = (float) FarmTransaction::query()
            ->where('type', 'expense')
            ->where('status', 'paid')
            ->whereBetween('transaction_at', [$startOfMonth, $endOfMonth])
            ->sum('amount');

        $expensePrevMonth = (float) FarmTransaction::query()
            ->where('type', 'expense')
            ->where('status', 'paid')
            ->whereBetween('transaction_at', [$prevStart, $prevEnd])
            ->sum('amount');

        $expenseDiff = $expensePrevMonth > 0
            ? round((($expenseMonth - $expensePrevMonth) / $expensePrevMonth) * 100, 1)
            : null;

        // Saldo líquido do mês (Receitas - Despesas)
        $netMonth = $incomeMonth - $expenseMonth;

        // Valores pendentes (a receber / a pagar)
        $pendingIncome = (float) FarmTransaction::query()
            ->where('type', 'income')
            ->where('status', 'pending')
            ->sum('amount');

        $pendingExpense = (float) FarmTransaction::query()
            ->where('type', 'expense')
            ->where('status', 'pending')
            ->sum('amount');

        return [
            Stat::make('Receitas (Mês)', $this->formatMoney($incomeMonth, $country))
                ->description(
                    $incomeDiff !== null
                        ? ($incomeDiff >= 0 ? "+{$incomeDiff}% face ao mês anterior" : "{$incomeDiff}% face ao mês anterior")
                        : 'Transações liquidadas neste mês'
                )
                ->descriptionIcon($incomeDiff !== null && $incomeDiff < 0 ? Heroicon::OutlinedArrowTrendingDown : Heroicon::OutlinedArrowTrendingUp)
                ->color('success'),

            Stat::make('Despesas (Mês)', $this->formatMoney($expenseMonth, $country))
                ->description(
                    $expenseDiff !== null
                        ? ($expenseDiff >= 0 ? "+{$expenseDiff}% face ao mês anterior" : "{$expenseDiff}% face ao mês anterior")
                        : 'Saídas liquidadas neste mês'
                )
                ->descriptionIcon($expenseDiff !== null && $expenseDiff > 0 ? Heroicon::OutlinedArrowTrendingUp : Heroicon::OutlinedArrowTrendingDown)
                ->color('danger'),

            Stat::make('Saldo Líquido (Mês)', $this->formatMoney($netMonth, $country))
                ->description($netMonth >= 0 ? 'Resultado positivo no mês' : 'Despesas acima das receitas no mês')
                ->descriptionIcon(Heroicon::OutlinedScale)
                ->color($netMonth >= 0 ? 'primary' : 'warning'),

            Stat::make('Pendentes', $this->formatMoney($pendingIncome - $pendingExpense, $country))
                ->description('A receber: ' . $this->formatMoney($pendingIncome, $country) . ' | A pagar: ' . $this->formatMoney($pendingExpense, $country))
                ->descriptionIcon(Heroicon::OutlinedClock)
                ->color('warning'),
        ];
    }

    public static function canView(): bool
    {
        return auth()->user()?->can('transacoes:listar') ?? false;
    }
}
