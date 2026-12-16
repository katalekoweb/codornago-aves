<?php

namespace App\Filament\Resources\VaccinationSchedules\Tables;

use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VaccinationSchedulesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                // TextColumn::make('farm.name')
                //     ->label('Exploração')
                //     ->searchable()
                //     ->sortable(),

                TextColumn::make('flock.name')
                    ->label('Lote')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vaccine.name')
                    ->label('Vacina')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('scheduled_date')
                    ->label('Data agendada')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('planned_quantity')
                    ->label('Qtd. prevista')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('planned_dosage')
                    ->label('Dosagem')
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'completed' => 'success',
                        'in_progress' => 'info',
                        'cancelled' => 'danger',
                        default => 'warning',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Pendente',
                        'in_progress' => 'Em curso',
                        'completed' => 'Concluída',
                        'cancelled' => 'Cancelada',
                        default => $state,
                    })
                    ->sortable(),
            ])
            ->defaultSort('scheduled_date', 'desc')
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

                SelectFilter::make('vaccine_id')
                    ->label('Vacina')
                    ->relationship('vaccine', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        'pending' => 'Pendente',
                        'in_progress' => 'Em curso',
                        'completed' => 'Concluída',
                        'cancelled' => 'Cancelada',
                    ]),
            ])
            ->recordActions([
                Action::make('markCompleted')
                    ->label('Concluir')
                    ->icon('heroicon-o-check-circle')
                    ->color('success')
                    ->visible(fn ($record): bool => $record->status !== 'completed'
                        && (auth()->user()?->can('vacinacao_agendas:editar') ?? false))
                    ->action(fn ($record) => $record->update(['status' => 'completed'])),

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
