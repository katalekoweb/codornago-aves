<?php

namespace App\Filament\Resources\FarmTransactions\Schemas;

use App\Models\FarmTransaction;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FarmTransactionInfolist
{
    private static function formatMoney(mixed $value, FarmTransaction $record): string
    {
        $country = $record->farm?->country;
        $decimals = (int) ($country?->currency_decimal_places ?? 2);
        $symbol = trim((string) ($country?->currency_symbol ?? ''));

        $formatted = number_format((float) ($value ?? 0), $decimals, ',', ' ');

        return $symbol !== '' ? "{$symbol} {$formatted}" : $formatted;
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Resumo da Transação')
                    ->columns(4)
                    ->schema([
                        TextEntry::make('type')
                            ->label('Tipo')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'income' => 'Receita',
                                default => 'Despesa',
                            })
                            ->color(fn (?string $state): string => match ($state) {
                                'income' => 'success',
                                default => 'danger',
                            }),

                        TextEntry::make('category')
                            ->label('Categoria')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'egg_sales' => 'Venda de Ovos',
                                'feed' => 'Ração e Alimentação',
                                'vaccines_health' => 'Vacinas e Saúde',
                                'flocks' => 'Aquisição de Aves / Lotes',
                                'labor' => 'Mão de Obra / Salários',
                                'utilities' => 'Água, Energia e Combustível',
                                'maintenance' => 'Manutenção e Equipamento',
                                default => $state ? ucfirst($state) : 'Outros',
                            }),

                        TextEntry::make('amount')
                            ->label('Valor')
                            ->weight('bold')
                            ->formatStateUsing(fn ($state, FarmTransaction $record): string => self::formatMoney($state, $record)),

                        TextEntry::make('status')
                            ->label('Estado')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'paid' => 'Pago',
                                'pending' => 'Pendente',
                                'cancelled' => 'Cancelado',
                                default => 'Pago',
                            })
                            ->color(fn (?string $state): string => match ($state) {
                                'paid' => 'success',
                                'pending' => 'warning',
                                default => 'danger',
                            }),
                    ]),

                Section::make('Detalhes e Referências')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('description')
                            ->label('Descrição')
                            ->columnSpan(2),

                        TextEntry::make('transaction_at')
                            ->label('Data da Transação')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('eggSale.sale_number')
                            ->label('Venda de Ovos')
                            ->placeholder('—'),

                        TextEntry::make('payment_method')
                            ->label('Meio de Pagamento')
                            ->placeholder('—')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'cash' => 'Numerário',
                                'bank_transfer' => 'Transferência Bancária',
                                'mobile_money' => 'Pagamento Móvel / Multicaixa',
                                'card' => 'Cartão',
                                'other' => 'Outro',
                                default => $state ?: '—',
                            }),

                        TextEntry::make('farm.country.currency_code')
                            ->label('Moeda')
                            ->badge()
                            ->placeholder('—'),
                    ]),

                Section::make('Observações e Auditoria')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('notes')
                            ->label('Notas')
                            ->placeholder('Sem observações')
                            ->columnSpanFull(),

                        TextEntry::make('creator.name')
                            ->label('Registado por')
                            ->placeholder('—'),

                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i'),
                    ]),
            ]);
    }
}
