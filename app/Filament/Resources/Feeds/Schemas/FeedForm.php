<?php

namespace App\Filament\Resources\Feeds\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FeedForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação e Tipo')
                    ->schema([
                        Select::make('farm_id')
                            ->label('Exploração')
                            ->relationship('farm', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('feed_type_id')
                            ->label('Tipo de Ração')
                            ->relationship(
                                name: 'feedType',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn ($query) => $query->where('is_active', true),
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->label('Nome')
                            ->required()
                            ->maxLength(255),
                        TextInput::make('manufacturer')
                            ->label('Fabricante')
                            ->maxLength(255),
                        Toggle::make('is_active')
                            ->label('Ativa')
                            ->default(true)
                            ->required(),
                    ])
                    ->columns(2),

                Section::make('Composição Nutricional e Custo')
                    ->schema([
                        TextInput::make('protein_percentage')
                            ->label('Proteína Bruta (%)')
                            ->numeric()
                            ->minValue(0)
                            ->maxValue(100)
                            ->step(0.01)
                            ->suffix('%'),
                        TextInput::make('unit_price_per_kg')
                            ->label('Preço Unitário / kg')
                            ->numeric()
                            ->minValue(0)
                            ->step(0.01)
                            ->prefix('Kz'),
                        Textarea::make('composition')
                            ->label('Composição')
                            ->rows(3)
                            ->maxLength(2000)
                            ->columnSpanFull(),
                        Textarea::make('description')
                            ->label('Descrição')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
