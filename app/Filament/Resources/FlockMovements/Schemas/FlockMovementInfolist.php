<?php

namespace App\Filament\Resources\FlockMovements\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class FlockMovementInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes do Movimento')
                    ->icon(Heroicon::OutlinedArrowsRightLeft)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('flock.name')
                            ->label('Lote')
                            ->weight('bold'),

                        TextEntry::make('movement_type')
                            ->label('Tipo de Movimento')
                            ->badge()
                            ->color(fn (?string $state): string => match ($state) {
                                'entry' => 'success',
                                'transfer' => 'info',
                                'sale' => 'primary',
                                'adjustment' => 'gray',
                                'mortality', 'culled' => 'danger',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'entry' => 'Entrada',
                                'transfer' => 'Transferência',
                                'mortality' => 'Mortalidade',
                                'culled' => 'Refugo / Descarte',
                                'sale' => 'Saída / Venda',
                                'adjustment' => 'Ajuste',
                                default => $state ?? '—',
                            }),

                        TextEntry::make('quantity')
                            ->label('Quantidade')
                            ->numeric()
                            ->weight('bold'),

                        TextEntry::make('farm.name')
                            ->label('Granja / Exploração')
                            ->placeholder('—'),

                        TextEntry::make('movement_at')
                            ->label('Data e Hora do Movimento')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('reason')
                            ->label('Motivo')
                            ->placeholder('Não informado'),

                        TextEntry::make('notes')
                            ->label('Observações')
                            ->placeholder('Sem observações')
                            ->columnSpanFull(),
                    ]),

                Section::make('Auditoria')
                    ->columns(3)
                    ->collapsed()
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
                    ]),
            ]);
    }
}
