<?php

namespace App\Filament\Resources\FarmSchedules\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FarmScheduleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes do evento')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('title')
                            ->label('Título'),

                        TextEntry::make('farm.name')
                            ->label('Exploração'),

                        TextEntry::make('category')
                            ->label('Categoria')
                            ->badge()
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'feeding' => 'Alimentação',
                                'vaccination' => 'Vacinação',
                                'management' => 'Maneio',
                                'maintenance' => 'Manutenção',
                                default => 'Outro',
                            }),

                        TextEntry::make('status')
                            ->label('Estado')
                            ->badge()
                            ->color(fn (string $state): string => match ($state) {
                                'completed' => 'success',
                                'in_progress' => 'info',
                                'cancelled' => 'danger',
                                default => 'warning',
                            })
                            ->formatStateUsing(fn (string $state): string => match ($state) {
                                'pending' => 'Pendente',
                                'in_progress' => 'Em curso',
                                'completed' => 'Concluído',
                                'cancelled' => 'Cancelado',
                                default => $state,
                            }),

                        TextEntry::make('starts_at')
                            ->label('Início')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('ends_at')
                            ->label('Fim')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('—'),

                        TextEntry::make('assignedTo.name')
                            ->label('Responsável')
                            ->placeholder('Não atribuído'),

                        TextEntry::make('createdBy.name')
                            ->label('Criado por')
                            ->placeholder('—'),

                        TextEntry::make('description')
                            ->label('Descrição')
                            ->placeholder('Sem descrição.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
