<?php

namespace App\Filament\Resources\EggConsumptions\Tables;

use App\Filament\Resources\EggConsumptions\EggConsumptionResource;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class EggConsumptionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('consumption_date')
                    ->label('Data')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('flock.name')
                    ->label('Lote')
                    ->placeholder('Geral')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('quantity_consumed')
                    ->label('Quantidade')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('purpose')
                    ->label('Finalidade')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'staff' => 'Equipa / Funcionários',
                        'donation' => 'Doação',
                        'sample' => 'Amostra / Teste',
                        'other' => 'Outro',
                        default => 'Consumo Interno',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'staff' => 'info',
                        'donation' => 'success',
                        'sample' => 'warning',
                        'other' => 'gray',
                        default => 'primary',
                    })
                    ->sortable(),

                TextColumn::make('notes')
                    ->label('Notas')
                    ->limit(40)
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('consumption_date', 'desc')
            ->filters([
                SelectFilter::make('flock_id')
                    ->label('Lote')
                    ->relationship('flock', 'name')
                    ->searchable()
                    ->preload(),

                SelectFilter::make('purpose')
                    ->label('Finalidade')
                    ->options([
                        'internal' => 'Consumo Interno',
                        'staff' => 'Equipa / Funcionários',
                        'donation' => 'Doação',
                        'sample' => 'Amostra / Teste',
                        'other' => 'Outro',
                    ]),

                Filter::make('consumption_date')
                    ->label('Período')
                    ->form([
                        DatePicker::make('from')->label('De')->native(false),
                        DatePicker::make('until')->label('Até')->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'] ?? null,
                                fn (Builder $q, $date): Builder => $q->whereDate('consumption_date', '>=', $date),
                            )
                            ->when(
                                $data['until'] ?? null,
                                fn (Builder $q, $date): Builder => $q->whereDate('consumption_date', '<=', $date),
                            );
                    }),

            ])
            ->recordActions([
                ViewAction::make()
                    ->visible(fn (Model $record): bool => EggConsumptionResource::canView($record)),
                EditAction::make()
                    ->visible(fn (Model $record): bool => EggConsumptionResource::canEdit($record)),
                DeleteAction::make()
                    ->visible(fn (Model $record): bool => EggConsumptionResource::canDelete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => EggConsumptionResource::canDeleteAny()),
                ]),
            ]);
    }
}
