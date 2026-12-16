<?php

namespace App\Filament\Resources\FarmTransactions\Tables;

use App\Filament\Resources\FarmTransactions\FarmTransactionResource;
use App\Models\FarmTransaction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class FarmTransactionsTable
{
    private static function formatMoney(mixed $value, FarmTransaction $record): string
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
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['farm.country', 'eggSale']))
            ->columns([
                TextColumn::make('transaction_at')
                    ->label('Data')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'income' => 'Receita',
                        default => 'Despesa',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'income' => 'success',
                        default => 'danger',
                    })
                    ->sortable(),

                TextColumn::make('category')
                    ->label('Categoria')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'egg_sales' => 'Venda de Ovos',
                        'feed' => 'Ração',
                        'vaccines_health' => 'Saúde / Vacinas',
                        'flocks' => 'Lotes / Aves',
                        'labor' => 'Mão de Obra',
                        'utilities' => 'Água / Energia',
                        'maintenance' => 'Manutenção',
                        default => $state ? ucfirst($state) : 'Outros',
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Descrição')
                    ->searchable()
                    ->limit(45),

                TextColumn::make('eggSale.sale_number')
                    ->label('Venda')
                    ->placeholder('—')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('amount')
                    ->label('Valor')
                    ->formatStateUsing(fn ($state, FarmTransaction $record): string => self::formatMoney($state, $record))
                    ->sortable(),

                TextColumn::make('status')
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
                    })
                    ->sortable(),
            ])
            ->defaultSort('transaction_at', 'desc')
            ->filters([
                SelectFilter::make('type')
                    ->label('Tipo')
                    ->options([
                        'income' => 'Receita',
                        'expense' => 'Despesa',
                    ]),

                SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        'paid' => 'Pago',
                        'pending' => 'Pendente',
                        'cancelled' => 'Cancelado',
                    ]),

                Filter::make('transaction_at')
                    ->label('Período')
                    ->form([
                        DatePicker::make('from')->label('De')->native(false),
                        DatePicker::make('until')->label('Até')->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $q, $date): Builder => $q->whereDate('transaction_at', '>=', $date),
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn (Builder $q, $date): Builder => $q->whereDate('transaction_at', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make()
                    ->visible(fn (Model $record): bool => FarmTransactionResource::canView($record)),
                EditAction::make()
                    ->visible(fn (Model $record): bool => FarmTransactionResource::canEdit($record)),
                DeleteAction::make()
                    ->visible(fn (Model $record): bool => FarmTransactionResource::canDelete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => FarmTransactionResource::canDeleteAny()),
                ]),
            ]);
    }
}
