<?php

namespace App\Filament\Resources\Vaccines\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VaccineInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes da vacina')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nome'),

                        TextEntry::make('manufacturer')
                            ->label('Fabricante')
                            ->placeholder('—'),

                        TextEntry::make('disease_prevented')
                            ->label('Doença prevenida')
                            ->placeholder('—'),

                        TextEntry::make('administration_method')
                            ->label('Via de administração')
                            ->placeholder('—'),

                        IconEntry::make('is_active')
                            ->label('Ativa')
                            ->boolean(),

                        TextEntry::make('updated_at')
                            ->label('Atualizada em')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('recommended_dosage')
                            ->label('Dosagem recomendada')
                            ->placeholder('Não especificada.')
                            ->columnSpanFull(),

                        TextEntry::make('description')
                            ->label('Descrição')
                            ->placeholder('Sem descrição.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
