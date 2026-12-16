<?php

namespace App\Filament\Resources\Feeds\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FeedInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação e Tipo')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nome'),
                        TextEntry::make('feedType.name')
                            ->label('Tipo de Ração')
                            ->badge(),
                        TextEntry::make('farm.name')
                            ->label('Exploração'),
                        TextEntry::make('manufacturer')
                            ->label('Fabricante')
                            ->placeholder('—'),
                        IconEntry::make('is_active')
                            ->label('Estado')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('danger'),
                    ])
                    ->columns(2),

                Section::make('Composição Nutricional e Custo')
                    ->schema([
                        TextEntry::make('protein_percentage')
                            ->label('Proteína Bruta')
                            ->suffix('%')
                            ->placeholder('—'),
                        TextEntry::make('unit_price_per_kg')
                            ->label('Preço Unitário / kg')
                            ->money('AOA', locale: 'pt_AO')
                            ->placeholder('—'),
                        TextEntry::make('composition')
                            ->label('Composição')
                            ->placeholder('Sem composição registada')
                            ->columnSpanFull(),
                        TextEntry::make('description')
                            ->label('Descrição')
                            ->placeholder('Sem descrição')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Registo')
                    ->schema([
                        TextEntry::make('creator.name')
                            ->label('Criado por')
                            ->placeholder('—'),
                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i'),
                        TextEntry::make('updated_at')
                            ->label('Atualizado em')
                            ->dateTime('d/m/Y H:i'),
                    ])
                    ->columns(3),
            ]);
    }
}
