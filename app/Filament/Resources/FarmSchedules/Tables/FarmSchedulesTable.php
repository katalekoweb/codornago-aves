<?php

namespace App\Filament\Resources\FarmSchedules\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FarmSchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('title')
                    ->label('Título')
                    ->searchable()
                    ->sortable(),


                TextColumn::make('category')
                    ->label('Categoria')
                    ->badge()
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'cleaning' => 'Limpeza',
                        'egg_collection' => 'Recolha de ovos',
                        'maintenance' => 'Manutenção',
                        'purchase' => 'Compra',
                        default => 'Outro',
                    })
                    ->sortable(),


                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn(string $state): string => match ($state) {
                        'completed' => 'success',
                        'in_progress' => 'info',
                        'cancelled' => 'danger',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn(string $state): string => match ($state) {
                        'pending' => 'Pendente',
                        'in_progress' => 'Em curso',
                        'completed' => 'Concluído',
                        'cancelled' => 'Cancelado',
                        default => $state,
                    })
                    ->sortable(),

                TextColumn::make('starts_at')
                    ->label('Início')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('ends_at')
                    ->label('Fim')
                    ->dateTime('d/m/Y H:i')
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('assignedTo.name')
                    ->label('Responsável')
                    ->placeholder('Não atribuído')
                    ->searchable()
                    ->sortable(),
            ])
            ->defaultSort('starts_at', 'desc')
            ->filters([
                SelectFilter::make('farm_id')
                    ->label('Exploração')
                    ->relationship('farm', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('category')
                    ->label('Categoria')
                    ->options([
                        'cleaning' => 'Limpeza',
                        'egg_collection' => 'Recolha de ovos',
                        'maintenance' => 'Manutenção',
                        'purchase' => 'Compra',
                        'other' => 'Outro',
                    ]),

                SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        'pending' => 'Pendente',
                        'in_progress' => 'Em curso',
                        'completed' => 'Concluído',
                        'cancelled' => 'Cancelado',
                    ]),

                SelectFilter::make('assigned_to')
                    ->label('Responsável')
                    ->relationship('assignedTo', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Action::make('markCompleted')
                    ->label('Concluir')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn($record): bool => $record->status !== 'completed'
                        && (auth()->user()?->can('agenda:editar') ?? false))
                    ->action(fn($record) => $record->update(['status' => 'completed'])),

                ViewAction::make(),
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
