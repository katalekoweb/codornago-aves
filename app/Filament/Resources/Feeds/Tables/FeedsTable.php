<?php

namespace App\Filament\Resources\Feeds\Tables;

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

class FeedsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('feedType.name')
                    ->label('Tipo de Ração')
                    ->badge()
                    ->searchable()
                    ->sortable(),
                TextColumn::make('farm.name')
                    ->label('Exploração')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),
                TextColumn::make('manufacturer')
                    ->label('Fabricante')
                    ->searchable()
                    ->sortable()
                    ->placeholder('—')
                    ->toggleable(),
                TextColumn::make('protein_percentage')
                    ->label('Proteína')
                    ->suffix('%')
                    ->sortable()
                    ->placeholder('—'),
                TextColumn::make('unit_price_per_kg')
                    ->label('Preço / kg')
                    ->money('AOA', locale: 'pt_AO')
                    ->sortable()
                    ->placeholder('—'),
                IconColumn::make('is_active')
                    ->label('Ativa')
                    ->boolean()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->label('Criado em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('feed_type_id')
                    ->label('Tipo de Ração')
                    ->relationship('feedType', 'name')
                    ->searchable()
                    ->preload(),
                SelectFilter::make('farm_id')
                    ->label('Exploração')
                    ->relationship('farm', 'name')
                    ->searchable()
                    ->preload(),
                TernaryFilter::make('is_active')
                    ->label('Estado')
                    ->placeholder('Todas')
                    ->trueLabel('Ativas')
                    ->falseLabel('Inativas'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->visible(fn () => auth()->user()?->can('racoes:visualizar') ?? false),
                EditAction::make()
                    ->visible(fn () => auth()->user()?->can('racoes:editar') ?? false),
                DeleteAction::make()
                    ->visible(fn () => auth()->user()?->can('racoes:eliminar') ?? false),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn () => auth()->user()?->can('racoes:eliminar') ?? false),
                ]),
            ])
            ->defaultSort('name');
    }
}
