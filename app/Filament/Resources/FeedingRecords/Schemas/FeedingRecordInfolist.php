<?php

namespace App\Filament\Resources\FeedingRecords\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FeedingRecordInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes da Alimentação')
                    ->schema([
                        TextEntry::make('fed_at')
                            ->label('Data e Hora')
                            ->dateTime('d/m/Y H:i'),
                        TextEntry::make('quantity_kg')
                            ->label('Quantidade Fornecida')
                            ->numeric(decimalPlaces: 2)
                            ->suffix(' kg')
                            ->badge()
                            ->color('success'),
                        TextEntry::make('farm.name')
                            ->label('Exploração'),
                        TextEntry::make('flock.name')
                            ->label('Lote'),
                        TextEntry::make('feed.name')
                            ->label('Ração')
                            ->badge(),
                        TextEntry::make('feedingSchedule.name')
                            ->label('Horário Planeado')
                            ->placeholder('Sem horário associado'),
                        TextEntry::make('notes')
                            ->label('Observações')
                            ->placeholder('Sem observações')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Registo')
                    ->schema([
                        TextEntry::make('creator.name')
                            ->label('Registado por')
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
