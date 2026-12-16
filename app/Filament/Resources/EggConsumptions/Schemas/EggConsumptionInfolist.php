<?php

namespace App\Filament\Resources\EggConsumptions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EggConsumptionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes do Consumo')
                    ->columns(4)
                    ->schema([
                        TextEntry::make('consumption_date')
                            ->label('Data do Consumo')
                            ->date('d/m/Y'),

                        TextEntry::make('flock.name')
                            ->label('Lote')
                            ->placeholder('Geral / Não especificado'),

                        TextEntry::make('quantity_consumed')
                            ->label('Quantidade Consumida')
                            ->numeric()
                            ->weight('bold'),

                        TextEntry::make('purpose')
                            ->label('Finalidade')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'staff' => 'Equipa / Funcionários',
                                'donation' => 'Doação',
                                'sample' => 'Amostra / Teste',
                                'other' => 'Outro',
                                default => 'Consumo Interno',
                            })
                            ->color(fn (?string $state): string => match ($state) {
                                'staff' => 'info',
                                'donation' => 'success',
                                'sample' => 'warning',
                                'other' => 'gray',
                                default => 'primary',
                            }),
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
