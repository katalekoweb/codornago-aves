<?php

namespace App\Filament\Resources\EggIncubations\Schemas;

use App\Models\EggIncubation;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EggIncubationInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação e Lotes')
                    ->columns(4)
                    ->schema([
                        TextEntry::make('batch_code')
                            ->label('Código')
                            ->placeholder('—'),

                        TextEntry::make('incubator_name')
                            ->label('Incubadora')
                            ->placeholder('—'),

                        TextEntry::make('sourceFlock.name')
                            ->label('Lote de Origem')
                            ->placeholder('—'),

                        TextEntry::make('hatchedFlock.name')
                            ->label('Lote Gerado')
                            ->placeholder('Ainda não criado'),
                    ]),

                Section::make('Cronograma e Estado')
                    ->columns(4)
                    ->schema([
                        TextEntry::make('incubation_start_date')
                            ->label('Início')
                            ->date('d/m/Y'),

                        TextEntry::make('expected_hatch_date')
                            ->label('Eclosão Prevista')
                            ->date('d/m/Y'),

                        TextEntry::make('actual_hatch_date')
                            ->label('Eclosão Real')
                            ->date('d/m/Y')
                            ->placeholder('—'),

                        TextEntry::make('status')
                            ->label('Estado')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'hatched' => 'Eclodido',
                                'cancelled' => 'Cancelado',
                                default => 'Em Incubação',
                            })
                            ->color(fn (?string $state): string => match ($state) {
                                'hatched' => 'success',
                                'cancelled' => 'danger',
                                default => 'warning',
                            }),
                    ]),

                Section::make('Resultados')
                    ->columns(5)
                    ->schema([
                        TextEntry::make('eggs_incubated')
                            ->label('Ovos Incubados')
                            ->numeric(),

                        TextEntry::make('chicks_hatched')
                            ->label('Pintos Nascidos')
                            ->numeric()
                            ->weight('bold'),

                        TextEntry::make('unhatched_eggs')
                            ->label('Não Eclodidos')
                            ->numeric(),

                        TextEntry::make('dead_chicks')
                            ->label('Mortos na Eclosão')
                            ->numeric(),

                        TextEntry::make('hatch_rate')
                            ->label('Taxa de Eclosão')
                            ->formatStateUsing(fn (EggIncubation $record): string => number_format($record->hatch_rate, 2, ',', ' ') . '%')
                            ->badge()
                            ->color('info'),
                    ]),

                Section::make('Observações e Auditoria')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('notes')
                            ->label('Notas')
                            ->placeholder('Sem observações')
                            ->columnSpanFull(),

                        TextEntry::make('creator.name')
                            ->label('Registado por')
                            ->placeholder('—'),

                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i'),
                    ]),
            ]);
    }
}
