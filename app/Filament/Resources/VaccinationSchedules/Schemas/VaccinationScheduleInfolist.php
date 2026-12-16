<?php

namespace App\Filament\Resources\VaccinationSchedules\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VaccinationScheduleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes da agenda de vacinação')
                    ->columns(2)
                    ->schema([
                        TextEntry::make('farm.name')
                            ->label('Exploração'),

                        TextEntry::make('flock.name')
                            ->label('Lote'),

                        TextEntry::make('vaccine.name')
                            ->label('Vacina'),

                        TextEntry::make('scheduled_date')
                            ->label('Data agendada')
                            ->date('d/m/Y'),

                        TextEntry::make('planned_quantity')
                            ->label('Quantidade prevista')
                            ->numeric(),

                        TextEntry::make('planned_dosage')
                            ->label('Dosagem prevista')
                            ->placeholder('—'),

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
                                'completed' => 'Concluída',
                                'cancelled' => 'Cancelada',
                                default => $state,
                            }),

                        TextEntry::make('createdBy.name')
                            ->label('Criado por')
                            ->placeholder('—'),

                        TextEntry::make('notes')
                            ->label('Notas')
                            ->placeholder('Sem notas.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
