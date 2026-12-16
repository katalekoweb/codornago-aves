<?php

namespace App\Filament\Resources\FeedingSchedules\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class FeedingSchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('feeding_time')
                    ->label('Hora')
                    ->time('H:i')
                    ->sortable(),
                TextColumn::make('name')
                    ->label('Designação')
                    ->searchable()
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('flock.name')
                    ->label('Lote')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('feed.name')
                    ->label('Ração')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('planned_quantity_kg')
                    ->label('Qtd. Planeada')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' kg')
                    ->sortable(),
                TextColumn::make('frequency')
                    ->label('Frequência')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'daily' => 'Diária',
                        'weekly' => 'Semanal',
                        'once' => 'Única',
                        default => $state ?? '—',
                    })
                    ->sortable(),
                TextColumn::make('farm.name')
                    ->label('Exploração')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('starts_on')
                    ->label('Início')
                    ->date('d/m/Y')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('ends_on')
                    ->label('Fim')
                    ->date('d/m/Y')
                    ->placeholder('—')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                IconColumn::make('is_active')
                    ->label('Ativo')
                    ->boolean()
                    ->sortable(),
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
                SelectFilter::make('frequency')
                    ->label('Frequência')
                    ->options([
                        'daily' => 'Diária',
                        'weekly' => 'Semanal',
                        'once' => 'Única',
                    ]),
                TernaryFilter::make('is_active')
                    ->label('Estado')
                    ->placeholder('Todos')
                    ->trueLabel('Ativos')
                    ->falseLabel('Inativos'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->visible(fn () => auth()->user()?->can('horarios_alimentacao:visualizar') ?? false),
                EditAction::make()
                    ->visible(fn () => auth()->user()?->can('horarios_alimentacao:editar') ?? false),
                DeleteAction::make()
                    ->visible(fn () => auth()->user()?->can('horarios_alimentacao:eliminar') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()?->can('horarios_alimentacao:eliminar') ?? false),
                ]),
            ])
            ->defaultSort('feeding_time');
    }
}
