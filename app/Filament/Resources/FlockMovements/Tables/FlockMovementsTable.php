<?php

namespace App\Filament\Resources\FlockMovements\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class FlockMovementsTable
{
    public static function configure(Table $table): Table
    {
        $user = auth()->user();
        $isAdmin = ($user?->hasRole('admin') ?? false) && empty($user?->farm_id);

        return $table
            ->defaultSort('movement_at', 'desc')
            ->columns([
                TextColumn::make('movement_at')
                    ->label('Data / Hora')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('farm.name')
                    ->label('Granja')
                    ->searchable()
                    ->sortable()
                    ->visible($isAdmin)
                    ->toggleable(),

                TextColumn::make('flock.name')
                    ->label('Lote')
                    ->description(fn ($record): ?string => $record->flock?->code)
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('movement_type')
                    ->label('Tipo')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'entry' => 'success',
                        'transfer' => 'info',
                        'sale' => 'primary',
                        'adjustment' => 'gray',
                        'mortality', 'culled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'entry' => 'Entrada',
                        'transfer' => 'Transferência',
                        'mortality' => 'Mortalidade',
                        'culled' => 'Refugo / Descarte',
                        'sale' => 'Saída / Venda',
                        'adjustment' => 'Ajuste',
                        default => $state ?? '—',
                    })
                    ->sortable(),

                TextColumn::make('quantity')
                    ->label('Quantidade')
                    ->numeric()
                    ->weight('bold')
                    ->alignRight()
                    ->sortable(),

                TextColumn::make('reason')
                    ->label('Motivo')
                    ->placeholder('—')
                    ->searchable()
                    ->limit(40)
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
                SelectFilter::make('movement_type')
                    ->label('Tipo de Movimento')
                    ->options([
                        'entry' => 'Entrada',
                        'transfer' => 'Transferência',
                        'mortality' => 'Mortalidade',
                        'culled' => 'Refugo / Descarte',
                        'sale' => 'Saída / Venda',
                        'adjustment' => 'Ajuste',
                    ]),

                SelectFilter::make('flock_id')
                    ->label('Lote')
                    ->relationship('flock', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Ver')
                    ->visible(fn (): bool => auth()->user()?->can('movimentos_lotes:visualizar') ?? false),

                EditAction::make()
                    ->label('Editar')
                    ->visible(fn (): bool => auth()->user()?->can('movimentos_lotes:editar') ?? false),

                DeleteAction::make()
                    ->label('Eliminar')
                    ->visible(fn (): bool => auth()->user()?->can('movimentos_lotes:eliminar') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Eliminar selecionados')
                        ->visible(fn (): bool => auth()->user()?->can('movimentos_lotes:eliminar') ?? false),
                ]),
            ]);
    }
}
