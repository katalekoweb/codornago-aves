<?php

namespace App\Filament\Resources\Flocks\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;

class FlocksTable
{
    public static function configure(Table $table): Table
    {
        $isAdmin = auth()->user()?->hasRole('admin') ?? false;

        return $table
            ->defaultSort('arrival_date', 'desc')
            ->columns([
                TextColumn::make('code')
                    ->label('Código')
                    ->badge()
                    ->color('gray')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Código copiado')
                    ->copyMessageDuration(1500),

                TextColumn::make('name')
                    ->label('Lote')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('farm.name')
                    ->label('Granja')
                    ->searchable()
                    ->sortable()
                    ->visible($isAdmin)
                    ->toggleable(),

                TextColumn::make('birdType.name')
                    ->label('Tipo de Ave')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('production_purpose')
                    ->label('Finalidade')
                    ->badge()
                    ->color('info')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'eggs' => 'Ovos / Postura',
                        'meat' => 'Carne / Corte',
                        'dual_purpose' => 'Dupla Aptidão',
                        'breeding' => 'Reprodução',
                        'other' => 'Outra',
                        default => $state ?? '—',
                    })
                    ->sortable(),

                TextColumn::make('sex')
                    ->label('Sexo')
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'mixed' => 'Misto',
                        'female' => 'Fêmeas',
                        'male' => 'Machos',
                        'unknown' => 'Não definido',
                        default => $state ?? '—',
                    })
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('initial_quantity')
                    ->label('Qtd. Inicial')
                    ->numeric()
                    ->alignRight()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('current_quantity')
                    ->label('Qtd. Atual')
                    ->numeric()
                    ->weight('bold')
                    ->alignRight()
                    ->sortable(),

                TextColumn::make('unit_purchase_price')
                    ->label('Preço Unit.')
                    ->numeric(decimalPlaces: 2)
                    ->prefix('Kz ')
                    ->placeholder('—')
                    ->alignRight()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('arrival_date')
                    ->label('Entrada')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('expected_sale_date')
                    ->label('Prev. Saída')
                    ->date('d/m/Y')
                    ->placeholder('—')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn (?string $state): string => match ($state) {
                        'active' => 'success',
                        'finished' => 'gray',
                        'sold' => 'info',
                        'archived' => 'warning',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'active' => 'Ativo',
                        'finished' => 'Concluído',
                        'sold' => 'Vendido',
                        'archived' => 'Arquivado',
                        default => $state ?? '—',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        'active' => 'Ativo',
                        'finished' => 'Concluído',
                        'sold' => 'Vendido',
                        'archived' => 'Arquivado',
                    ]),

                SelectFilter::make('production_purpose')
                    ->label('Finalidade')
                    ->options([
                        'eggs' => 'Ovos / Postura',
                        'meat' => 'Carne / Corte',
                        'dual_purpose' => 'Dupla Aptidão',
                        'breeding' => 'Reprodução',
                        'other' => 'Outra',
                    ]),

                SelectFilter::make('bird_type_id')
                    ->label('Tipo de Ave')
                    ->relationship('birdType', 'name')
                    ->searchable()
                    ->preload(),

                TrashedFilter::make()
                    ->label('Registos Eliminados'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->label('Ver')
                    ->visible(fn (): bool => auth()->user()?->can('lotes:visualizar') ?? false),

                EditAction::make()
                    ->label('Editar')
                    ->visible(fn (): bool => auth()->user()?->can('lotes:editar') ?? false),

                DeleteAction::make()
                    ->label('Eliminar')
                    ->visible(fn (): bool => auth()->user()?->can('lotes:eliminar') ?? false),

                // RestoreAction::make()
                //     ->label('Restaurar')
                //     ->visible(fn (): bool => auth()->user()?->can('lotes:eliminar') ?? false),

                // ForceDeleteAction::make()
                //     ->label('Eliminar permanentemente')
                //     ->visible(fn (): bool => auth()->user()?->can('lotes:eliminar') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->label('Eliminar selecionados')
                        ->visible(fn (): bool => auth()->user()?->can('lotes:eliminar') ?? false),

                    // RestoreBulkAction::make()
                    //     ->label('Restaurar selecionados')
                    //     ->visible(fn (): bool => auth()->user()?->can('lotes:eliminar') ?? false),

                    // ForceDeleteBulkAction::make()
                    //     ->label('Eliminar permanentemente')
                    //     ->visible(fn (): bool => auth()->user()?->can('lotes:eliminar') ?? false),
                ]),
            ]);
    }
}
