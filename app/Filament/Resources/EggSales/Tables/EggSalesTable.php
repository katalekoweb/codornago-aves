<?php

namespace App\Filament\Resources\EggSales\Tables;

use App\Models\EggSale;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EggSalesTable
{
    private static function formatMoney(mixed $value, EggSale $record): string
    {
        $country = $record->farm?->country;
        $decimals = (int) ($country?->currency_decimal_places ?? 2);
        $symbol = trim((string) ($country?->currency_symbol ?? ''));

        $formatted = number_format((float) ($value ?? 0), $decimals, ',', ' ');

        return $symbol !== '' ? "{$symbol} {$formatted}" : $formatted;
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('sale_number')
                    ->label('Nº da Venda')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('sale_date')
                    ->label('Data')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('customer_name')
                    ->label('Cliente')
                    ->placeholder('Consumidor final')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('quantity_sold')
                    ->label('Qtd.')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('unit_price')
                    ->label('Preço Unit.')
                    ->formatStateUsing(fn ($state, EggSale $record): string => self::formatMoney($state, $record))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('discount')
                    ->label('Desconto')
                    ->formatStateUsing(fn ($state, EggSale $record): string => self::formatMoney($state, $record))
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->formatStateUsing(fn ($state, EggSale $record): string => self::formatMoney($state, $record))
                    ->sortable(),

                TextColumn::make('payment_status')
                    ->label('Pagamento')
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
                    })
                    ->sortable(),
            ])
            ->defaultSort('sale_date', 'desc')
            ->filters([
                SelectFilter::make('payment_status')
                    ->label('Estado do Pagamento')
                    ->options([
                        'pending' => 'Pendente',
                        'paid' => 'Pago',
                        'partial' => 'Parcial',
                        'cancelled' => 'Cancelado',
                    ]),

                Filter::make('sale_date')
                    ->label('Período')
                    ->form([
                        DatePicker::make('from')->label('De')->native(false),
                        DatePicker::make('until')->label('Até')->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $q, $date): Builder => $q->whereDate('sale_date', '>=', $date),
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn (Builder $q, $date): Builder => $q->whereDate('sale_date', '<=', $date),
                            );
                    }),

            ])
            ->recordActions([
                ViewAction::make()
                    ->visible(fn (): bool => auth()->user()?->can('vendas_ovos:visualizar') ?? false),
                EditAction::make()
                    ->visible(fn (): bool => auth()->user()?->can('vendas_ovos:editar') ?? false),
                DeleteAction::make()
                    ->visible(fn (): bool => auth()->user()?->can('vendas_ovos:eliminar') ?? false)
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => auth()->user()?->can('vendas_ovos:eliminar') ?? false)
                ]),
            ]);
    }
}
