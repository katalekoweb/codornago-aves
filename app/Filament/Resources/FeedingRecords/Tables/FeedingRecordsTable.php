<?php

namespace App\Filament\Resources\FeedingRecords\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\Summarizers\Sum;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class FeedingRecordsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('fed_at')
                    ->label('Data e Hora')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),
                TextColumn::make('flock.name')
                    ->label('Lote')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('feed.name')
                    ->label('Ração')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('quantity_kg')
                    ->label('Quantidade')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' kg')
                    ->sortable()
                    ->summarize([
                        Sum::make()
                            ->label('Total')
                            ->numeric(decimalPlaces: 2)
                            ->suffix(' kg'),
                    ]),
                TextColumn::make('feedingSchedule.name')
                    ->label('Horário')
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('farm.name')
                    ->label('Exploração')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('creator.name')
                    ->label('Registado por')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('notes')
                    ->label('Observações')
                    ->limit(40)
                    ->tooltip(fn ($state) => $state)
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('farm_id')
                    ->label('Exploração')
                    ->relationship('farm', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('flock_id')
                    ->label('Lote')
                    ->relationship('flock', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('feed_id')
                    ->label('Ração')
                    ->relationship('feed', 'name')
                    ->searchable()
                    ->preload(),
                Filter::make('fed_at')
                    ->label('Período')
                    ->form([
                        DatePicker::make('from')
                            ->label('De'),
                        DatePicker::make('until')
                            ->label('Até'),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('fed_at', '>=', $date),
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn (Builder $query, $date): Builder => $query->whereDate('fed_at', '<=', $date),
                            );
                    }),
            ])
            ->recordActions([
                ViewAction::make()
                    ->visible(fn () => auth()->user()?->can('alimentacao:visualizar') ?? false),
                EditAction::make()
                    ->visible(fn () => auth()->user()?->can('alimentacao:editar') ?? false),
                DeleteAction::make()
                    ->visible(fn () => auth()->user()?->can('alimentacao:eliminar') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()?->can('alimentacao:eliminar') ?? false),
                ]),
            ])
            ->defaultSort('fed_at', 'desc');
    }
}
