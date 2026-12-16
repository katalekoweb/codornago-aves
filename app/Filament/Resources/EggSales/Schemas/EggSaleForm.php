<?php

namespace App\Filament\Resources\EggSales\Schemas;

use App\Models\Country;
use App\Models\EggSale;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class EggSaleForm
{
    private static function resolveCountry(?EggSale $record = null): ?Country
    {
        if ($record?->farm?->country) {
            return $record->farm->country;
        }

        $user = auth()->user();

        // Ajusta para o método/relação da exploração ativa no teu projeto, se necessário
        $farm = $user?->currentFarm ?? $user?->farm ?? null;

        return $farm?->country;
    }

    private static function resolveCurrencySymbol(?EggSale $record = null): string
    {
        return self::resolveCountry($record)?->currency_symbol ?? '';
    }

    private static function resolveDecimalPlaces(?EggSale $record = null): int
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

    private static function recalculateTotal(Get $get, Set $set, ?EggSale $record = null): void
    {
        $decimals = self::resolveDecimalPlaces($record);
        $quantity = (float) ($get('quantity_sold') ?? 0);
        $unitPrice = (float) ($get('unit_price') ?? 0);
        $discount = (float) ($get('discount') ?? 0);

        $total = max(0, round(($quantity * $unitPrice) - $discount, $decimals));

        $set('total_amount', $total);
    }

    public static function configure(Schema $schema): Schema
    {
        $symbol = fn (?EggSale $record): string => self::resolveCurrencySymbol($record);
        $decimals = fn (?EggSale $record): int => self::resolveDecimalPlaces($record);
        $step = fn (?EggSale $record): string => self::stepFromDecimals(self::resolveDecimalPlaces($record));

        return $schema
            ->components([
                Hidden::make('created_by')
                    ->default(fn () => auth()->id())
                    ->dehydrated(),

                Section::make('Dados da Venda')
                    ->columns(3)
                    ->schema([
                        TextInput::make('sale_number')
                            ->label('Nº da Venda')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('customer_name')
                            ->label('Cliente')
                            ->maxLength(255),

                        DateTimePicker::make('sale_date')
                            ->label('Data da Venda')
                            ->default(now())
                            ->native(false)
                            ->required(),
                    ]),

                Section::make('Valores e Pagamento')
                    ->columns(4)
                    ->schema([
                        TextInput::make('quantity_sold')
                            ->label('Quantidade')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set, ?EggSale $record) => self::recalculateTotal($get, $set, $record)),

                        TextInput::make('unit_price')
                            ->label('Preço Unitário')
                            ->numeric()
                            ->minValue(0)
                            ->prefix($symbol)
                            ->step($step)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set, ?EggSale $record) => self::recalculateTotal($get, $set, $record)),

                        TextInput::make('discount')
                            ->label('Desconto')
                            ->numeric()
                            ->minValue(0)
                            ->prefix($symbol)
                            ->step($step)
                            ->default(0)
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (Get $get, Set $set, ?EggSale $record) => self::recalculateTotal($get, $set, $record)),

                        TextInput::make('total_amount')
                            ->label('Total')
                            ->numeric()
                            ->minValue(0)
                            ->prefix($symbol)
                            ->step($step)
                            ->formatStateUsing(fn ($state, ?EggSale $record) => filled($state)
                                ? number_format((float) $state, $decimals($record), '.', '')
                                : null)
                            ->required(),

                        Select::make('payment_status')
                            ->label('Estado do Pagamento')
                            ->options([
                                'pending' => 'Pendente',
                                'paid' => 'Pago',
                                'partial' => 'Parcial',
                                'cancelled' => 'Cancelado',
                            ])
                            ->default('pending')
                            ->native(false)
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
