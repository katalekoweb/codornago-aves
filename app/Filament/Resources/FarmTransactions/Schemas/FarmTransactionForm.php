<?php

namespace App\Filament\Resources\FarmTransactions\Schemas;

use App\Models\Country;
use App\Models\EggSale;
use App\Models\FarmTransaction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class FarmTransactionForm
{
    private static function resolveCountry(?FarmTransaction $record = null): ?Country
    {
        if ($record?->farm?->country) {
            return $record->farm->country;
        }

        $user = auth()->user();
        $farm = $user?->currentFarm ?? $user?->farm ?? null;

        return $farm?->country;
    }

    private static function resolveCurrencySymbol(?FarmTransaction $record = null): string
    {
        return self::resolveCountry($record)?->currency_symbol ?? '';
    }

    private static function resolveDecimalPlaces(?FarmTransaction $record = null): int
    {
        return (int) (self::resolveCountry($record)?->currency_decimal_places ?? 2);
    }

    private static function stepFromDecimals(int $decimals): string
    {
        if ($decimals <= 0) {
            return '1';
        }

        return '0.' . str_repeat('0', $decimals - 1) . '1';
    }

    public static function configure(Schema $schema): Schema
    {
        $symbol = fn (?FarmTransaction $record): string => self::resolveCurrencySymbol($record);
        $decimals = fn (?FarmTransaction $record): int => self::resolveDecimalPlaces($record);
        $step = fn (?FarmTransaction $record): string => self::stepFromDecimals(self::resolveDecimalPlaces($record));

        return $schema
            ->components([
                Hidden::make('created_by')
                    ->default(fn () => auth()->id())
                    ->dehydrated(),

                Section::make('Classificação e Data')
                    ->columns(4)
                    ->schema([
                        Select::make('type')
                            ->label('Tipo')
                            ->options([
                                'income' => 'Receita / Entrada',
                                'expense' => 'Despesa / Saída',
                            ])
                            ->default('expense')
                            ->native(false)
                            ->live()
                            ->required(),

                        Select::make('category')
                            ->label('Categoria')
                            ->options([
                                'egg_sales' => 'Venda de Ovos',
                                'feed' => 'Ração e Alimentação',
                                'vaccines_health' => 'Vacinas e Saúde',
                                'flocks' => 'Aquisição de Aves / Lotes',
                                'labor' => 'Mão de Obra / Salários',
                                'utilities' => 'Água, Energia e Combustível',
                                'maintenance' => 'Manutenção e Equipamento',
                                'other' => 'Outros',
                            ])
                            ->searchable()
                            ->native(false)
                            ->required(),

                        DateTimePicker::make('transaction_at')
                            ->label('Data da Transação')
                            ->default(now())
                            ->native(false)
                            ->required(),

                        Select::make('status')
                            ->label('Estado')
                            ->options([
                                'paid' => 'Pago / Liquidado',
                                'pending' => 'Pendente',
                                'cancelled' => 'Cancelado',
                            ])
                            ->default('paid')
                            ->native(false)
                            ->required(),
                    ]),

                Section::make('Detalhes e Valor')
                    ->columns(4)
                    ->schema([
                        TextInput::make('description')
                            ->label('Descrição')
                            ->required()
                            ->maxLength(255)
                            ->columnSpan(2),

                        Select::make('egg_sale_id')
                            ->label('Venda de Ovos Associada')
                            ->relationship('eggSale', 'sale_number')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->live()
                            ->afterStateUpdated(function (?string $state, Set $set, Get $get): void {
                                if (! filled($state)) {
                                    return;
                                }

                                $sale = EggSale::query()->find($state);

                                if ($sale && blank($get('amount'))) {
                                    $set('amount', $sale->total_amount);
                                }
                            }),

                        Select::make('payment_method')
                            ->label('Meio de Pagamento')
                            ->options([
                                'cash' => 'Numerário',
                                'bank_transfer' => 'Transferência Bancária',
                                'mobile_money' => 'Pagamento Móvel / Multicaixa',
                                'card' => 'Cartão',
                                'other' => 'Outro',
                            ])
                            ->searchable()
                            ->native(false)
                            ->nullable(),

                        TextInput::make('amount')
                            ->label('Valor')
                            ->numeric()
                            ->minValue(0.01)
                            ->step($step)
                            ->prefix($symbol)
                            ->formatStateUsing(fn ($state, ?FarmTransaction $record) => filled($state)
                                ? number_format((float) $state, $decimals($record), '.', '')
                                : null)
                            ->required(),
                    ]),

                Section::make('Observações')
                    ->schema([
                        Textarea::make('notes')
                            ->label('Notas')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
