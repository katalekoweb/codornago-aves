<?php

namespace App\Filament\Resources\FlockDailyRecords\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FlockDailyRecordsTable
{
    public static function configure(Table $table): Table
    {
        $user = auth()->user();
        $showFarm = ($user?->hasRole('admin') ?? false) && empty($user?->farm_id);

        return $table
            ->defaultSort('record_date', 'desc')
            ->columns([
                TextColumn::make('record_date')
                    ->label('Data')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('farm.name')
                    ->label('Granja')
                    ->searchable()
                    ->sortable()
                    ->visible($showFarm)
                    ->toggleable(),

                TextColumn::make('flock.name')
                    ->label('Lote')
                    ->description(fn ($record): ?string => $record->flock?->code)
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('quantity_alive')
                    ->label('Aves Vivas')
                    ->numeric()
                    ->weight('bold')
                    ->alignRight()
                    ->sortable(),

                TextColumn::make('water_consumed_liters')
                    ->label('Água (L)')
                    ->numeric(decimalPlaces: 2)
                    ->suffix(' L')
                    ->placeholder('—')
                    ->alignRight()
                    ->sortable(),

                TextColumn::make('average_weight_kg')
                    ->label('Peso Médio')
                    ->numeric(decimalPlaces: 3)
                    ->suffix(' kg')
                    ->placeholder('—')
                    ->alignRight()
                    ->sortable(),

                TextColumn::make('temperature_celsius')
                    ->label('Temperatura')
                    ->numeric(decimalPlaces: 1)
                    ->suffix(' °C')
                    ->placeholder('—')
                    ->alignRight()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('creator.name')
                    ->label('Registado por')
                    ->placeholder('—')
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('flock_id')
                    ->label('Lote')
                    ->relationship('flock', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Ver')
                    ->visible(fn (): bool => auth()->user()?->can('registos_diarios:visualizar') ?? false),

                EditAction::make()
                    ->label('Editar')
                    ->visible(fn (): bool => auth()->user()?->can('registos_diarios:editar') ?? false),

                DeleteAction::make()
                    ->label('Eliminar')
                    ->visible(fn (): bool => auth()->user()?->can('registos_diarios:eliminar') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Eliminar selecionados')
                        ->visible(fn (): bool => auth()->user()?->can('registos_diarios:eliminar') ?? false),
                ]),
            ]);
    }
}
