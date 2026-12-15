<?php

namespace App\Filament\Resources\Activities\Tables;

use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Spatie\Activitylog\Models\Activity;

class ActivitiesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('created_at', 'desc')
            ->columns([
                TextColumn::make('log_name')
                    ->label('Canal')
                    ->badge()
                    ->color('gray')
                    ->placeholder('default')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('event')
                    ->label('Evento')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'created' => 'success',
                        'updated' => 'warning',
                        'deleted' => 'danger',
                        default => 'info',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'created' => 'Criado',
                        'updated' => 'Atualizado',
                        'deleted' => 'Eliminado',
                        default => $state ?? '—',
                    })
                    ->searchable()
                    ->sortable(),

                TextColumn::make('description')
                    ->label('Descrição')
                    ->searchable()
                    ->sortable()
                    ->wrap(),

                TextColumn::make('subject_type')
                    ->label('Registo')
                    ->formatStateUsing(fn (?string $state, Activity $record): string => $state
                        ? class_basename($state) . ($record->subject_id ? " #{$record->subject_id}" : '')
                        : '—')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('causer.name')
                    ->label('Utilizador')
                    ->placeholder('Sistema')
                    ->description(fn (Activity $record): ?string => $record->causer_type
                        ? class_basename($record->causer_type) . ($record->causer_id ? " #{$record->causer_id}" : '')
                        : null)
                    ->searchable(query: function (Builder $query, string $search): Builder {
                        return $query->whereHasMorph('causer', '*', function (Builder $q) use ($search): void {
                            $q->where('name', 'like', "%{$search}%");
                        });
                    })
                    ->toggleable(),

                TextColumn::make('created_at')
                    ->label('Data / Hora')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('log_name')
                    ->label('Canal')
                    ->options(fn (): array => Activity::query()
                        ->whereNotNull('log_name')
                        ->distinct()
                        ->pluck('log_name', 'log_name')
                        ->all()),

                SelectFilter::make('event')
                    ->label('Evento')
                    ->options([
                        'created' => 'Criado',
                        'updated' => 'Atualizado',
                        'deleted' => 'Eliminado',
                    ]),
            ])
            ->recordActions([
                ViewAction::make()->label('Ver'),
            ])
            ->toolbarActions([]);
    }
}
