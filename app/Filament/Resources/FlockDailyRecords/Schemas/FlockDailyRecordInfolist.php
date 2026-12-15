<?php

namespace App\Filament\Resources\FlockDailyRecords\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class FlockDailyRecordInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação e Data do Registo')
                    ->icon(Heroicon::OutlinedClipboardDocumentList)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('flock.name')
                            ->label('Lote')
                            ->weight('bold'),

                        TextEntry::make('record_date')
                            ->label('Data do Registo')
                            ->date('d/m/Y'),

                        TextEntry::make('quantity_alive')
                            ->label('Aves Vivas')
                            ->numeric()
                            ->weight('bold'),

                        TextEntry::make('farm.name')
                            ->label('Granja / Exploração')
                            ->placeholder('—'),
                    ]),

                Section::make('Consumo, Peso e Ambiente')
                    ->icon(Heroicon::OutlinedScale)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('water_consumed_liters')
                            ->label('Água Consumida')
                            ->numeric(decimalPlaces: 2)
                            ->suffix(' L')
                            ->placeholder('Não informado'),

                        TextEntry::make('average_weight_kg')
                            ->label('Peso Médio')
                            ->numeric(decimalPlaces: 3)
                            ->suffix(' kg')
                            ->placeholder('Não informado'),

                        TextEntry::make('temperature_celsius')
                            ->label('Temperatura')
                            ->numeric(decimalPlaces: 1)
                            ->suffix(' °C')
                            ->placeholder('Não informada'),
                    ]),

                Section::make('Observações e Auditoria')
                    ->columns(3)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('notes')
                            ->label('Observações')
                            ->placeholder('Sem observações')
                            ->columnSpanFull(),

                        TextEntry::make('creator.name')
                            ->label('Registado por')
                            ->placeholder('—'),

                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('updated_at')
                            ->label('Atualizado em')
                            ->dateTime('d/m/Y H:i'),
                    ]),
            ]);
    }
}
