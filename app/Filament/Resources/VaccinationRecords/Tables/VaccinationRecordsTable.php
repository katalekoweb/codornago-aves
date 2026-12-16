<?php

namespace App\Filament\Resources\VaccinationRecords\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class VaccinationRecordsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('farm.name')
                    ->label('Exploração')
                    ->searchable()
                    ->sortable()
                    ->visible(fn (): bool => auth()->user()?->hasRole('admin') ?? false),

                TextColumn::make('flock.name')
                    ->label('Lote')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('vaccine.name')
                    ->label('Vacina')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('administered_at')
                    ->label('Aplicada em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable(),

                TextColumn::make('quantity_vaccinated')
                    ->label('Qtd. vacinada')
                    ->numeric()
                    ->suffix(' aves')
                    ->sortable(),

                TextColumn::make('dosage')
                    ->label('Dosagem')
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('administered_by')
                    ->label('Aplicada por')
                    ->placeholder('—')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('next_vaccination_date')
                    ->label('Próximo reforço')
                    ->date('d/m/Y')
                    ->badge()
                    ->color('info')
                    ->placeholder('—')
                    ->sortable(),
            ])
            ->defaultSort('administered_at', 'desc')
            ->filters([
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
            ])
            ->recordActions([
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
