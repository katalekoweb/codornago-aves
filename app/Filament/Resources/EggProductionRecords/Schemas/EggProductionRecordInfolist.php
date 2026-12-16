<?php

namespace App\Filament\Resources\EggProductionRecords\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EggProductionRecordInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes do Registo')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('farm.name')
                            ->label('Exploração'),

                        TextEntry::make('flock.name')
                            ->label('Lote'),

                        TextEntry::make('production_date')
                            ->label('Data de Produção')
                            ->date('d/m/Y'),
                    ]),

                Section::make('Produção')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('eggs_collected')
                            ->label('Ovos Recolhidos')
                            ->numeric(),

                        TextEntry::make('broken_eggs')
                            ->label('Ovos Partidos')
                            ->numeric()
                            ->badge()
                            ->color(fn ($state): string => (int) $state > 0 ? 'warning' : 'success'),

                        TextEntry::make('rejected_eggs')
                            ->label('Ovos Rejeitados')
                            ->numeric()
                            ->badge()
                            ->color(fn ($state): string => (int) $state > 0 ? 'danger' : 'success'),

                        TextEntry::make('notes')
                            ->label('Notas')
                            ->placeholder('Sem observações')
                            ->columnSpanFull(),
                    ]),

                Section::make('Auditoria')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('creator.name') // ajusta o nome da relação em EggProductionRecord se for diferente de 'creator'
                            ->label('Registado por')
                            ->placeholder('—'),

                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i'),
                    ]),
            ]);
    }
}
