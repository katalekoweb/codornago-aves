<?php

namespace App\Filament\Resources\EggSales\Schemas;

use App\Models\EggSale;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EggSaleInfolist
{
    private static function formatMoney(mixed $value, EggSale $record): string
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
                Section::make('Dados da Venda')
                    ->columns(4)
                    ->schema([
                        TextEntry::make('sale_number')
                            ->label('Nº da Venda'),

                        TextEntry::make('customer_name')
                            ->label('Cliente')
                            ->placeholder('Consumidor final'),

                        TextEntry::make('sale_date')
                            ->label('Data da Venda')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('farm.country.currency_code')
                            ->label('Moeda')
                            ->badge()
                            ->placeholder('—'),
                    ]),

                Section::make('Valores e Pagamento')
                    ->columns(4)
                    ->schema([
                        TextEntry::make('quantity_sold')
                            ->label('Quantidade')
                            ->numeric(),

                        TextEntry::make('unit_price')
                            ->label('Preço Unitário')
                            ->formatStateUsing(fn ($state, EggSale $record): string => self::formatMoney($state, $record)),

                        TextEntry::make('discount')
                            ->label('Desconto')
                            ->formatStateUsing(fn ($state, EggSale $record): string => self::formatMoney($state, $record)),

                        TextEntry::make('total_amount')
                            ->label('Total')
                            ->weight('bold')
                            ->formatStateUsing(fn ($state, EggSale $record): string => self::formatMoney($state, $record)),

                        TextEntry::make('payment_status')
                            ->label('Estado do Pagamento')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'paid' => 'Pago',
                                'partial' => 'Parcial',
                                'cancelled' => 'Cancelado',
                                default => 'Pendente',
                            })
                            ->color(fn (?string $state): string => match ($state) {
                                'paid' => 'success',
                                'partial' => 'warning',
                                'cancelled' => 'danger',
                                default => 'gray',
                            }),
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
