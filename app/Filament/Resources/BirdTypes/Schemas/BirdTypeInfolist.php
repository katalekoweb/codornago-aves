<?php

namespace App\Filament\Resources\BirdTypes\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class BirdTypeInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação do Tipo de Ave')
                    ->icon(Heroicon::OutlinedSparkles)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nome')
                            ->weight('bold'),

                        TextEntry::make('scientific_name')
                            ->label('Nome Científico')
                            ->placeholder('Não definido'),

                        IconEntry::make('is_active')
                            ->label('Ativo')
                            ->boolean(),

                        TextEntry::make('description')
                            ->label('Descrição / Observações')
                            ->placeholder('Sem descrição')
                            ->columnSpanFull(),
                    ]),

                Section::make('Registo')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('updated_at')
                            ->label('Última atualização')
                            ->dateTime('d/m/Y H:i'),
                    ]),
            ]);
    }
}
