<?php

namespace App\Filament\Resources\FeedStocks\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;

class FeedStockForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Exploração e Ração')
                    ->schema([
                        Select::make('farm_id')
                            ->label('Exploração')
                            ->relationship('farm', 'name')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required(),
                        Select::make('feed_id')
                            ->label('Ração')
                            ->relationship(
                                name: 'feed',
                                titleAttribute: 'name',
                                modifyQueryUsing: function ($query, Get $get) {
                                    $farmId = $get('farm_id');

                                    $query->where('is_active', true);

                                    if ($farmId) {
                                        $query->where('farm_id', $farmId);
                                    }
                                },
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                    ])
                    ->columns(2),

                Section::make('Quantidades em Stock')
                    ->schema([
                        TextInput::make('quantity_kg')
                            ->label('Quantidade Atual (kg)')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->default(0)
                            ->suffix('kg'),
                        TextInput::make('minimum_quantity_kg')
                            ->label('Quantidade Mínima (kg)')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->default(0)
                            ->suffix('kg'),
                    ])
                    ->columns(2),
            ]);
    }
}
