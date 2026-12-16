<?php

namespace App\Filament\Resources\FeedStocks\Tables;

use App\Models\FeedStock;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FeedStocksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('farm.name')
                    ->label('Exploração')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('feed.name')
                    ->label('Ração')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('feed.feedType.name')
                    ->label('Tipo')
                    ->badge()
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('quantity_kg')
                    ->label('Quantidade (kg)')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' kg')
                    ->sortable()
                    ->color(function (FeedStock $record): string {
                        if ((float) $record->quantity_kg <= 0) {
                            return 'danger';
                        }

                        if ((float) $record->quantity_kg <= (float) $record->minimum_quantity_kg) {
                            return 'warning';
                        }

                        return 'success';
                    }),
                TextColumn::make('minimum_quantity_kg')
                    ->label('Mínimo (kg)')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' kg')
                    ->sortable(),
                TextColumn::make('stock_status')
                    ->label('Estado')
                    ->badge()
                    ->state(function (FeedStock $record): string {
                        if ((float) $record->quantity_kg <= 0) {
                            return 'Esgotado';
                        }

                        if ((float) $record->quantity_kg <= (float) $record->minimum_quantity_kg) {
                            return 'Abaixo do mínimo';
                        }

                        return 'Normal';
                    })
                    ->color(function (FeedStock $record): string {
                        if ((float) $record->quantity_kg <= 0) {
                            return 'danger';
                        }

                        if ((float) $record->quantity_kg <= (float) $record->minimum_quantity_kg) {
                            return 'warning';
                        }

                        return 'success';
                    }),
                TextColumn::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('farm_id')
                    ->label('Exploração')
                    ->relationship('farm', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('feed_id')
                    ->label('Ração')
                    ->relationship('feed', 'name')
                    ->searchable()
                    ->preload(),
                Filter::make('low_stock')
                    ->label('Abaixo do mínimo ou esgotado')
                    ->query(fn (Builder $query): Builder => $query->whereColumn('quantity_kg', '<=', 'minimum_quantity_kg')),
            ])
            ->recordActions([
                ViewAction::make()
                    ->visible(fn () => auth()->user()?->can('stock_racao:visualizar') ?? false),
                EditAction::make()
                    ->visible(fn () => auth()->user()?->can('stock_racao:editar') ?? false),
                DeleteAction::make()
                    ->visible(fn () => auth()->user()?->can('stock_racao:eliminar') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()?->can('stock_racao:eliminar') ?? false),
                ]),
            ])
            ->defaultSort('farm_id');
    }
}
