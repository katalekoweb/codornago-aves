<?php

namespace App\Filament\Resources\FeedingSchedules\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FeedingScheduleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação')
                    ->schema([
                        TextEntry::make('name')
                            ->label('Designação')
                            ->placeholder('Sem designação'),
                        IconEntry::make('is_active')
                            ->label('Estado')
                            ->boolean()
                            ->trueIcon('heroicon-o-check-circle')
                            ->falseIcon('heroicon-o-x-circle')
                            ->trueColor('success')
                            ->falseColor('danger'),
                        TextEntry::make('farm.name')
                            ->label('Exploração'),
                        TextEntry::make('flock.name')
                            ->label('Lote'),
                        TextEntry::make('feed.name')
                            ->label('Ração')
                            ->badge(),
                    ])
                    ->columns(2),

                Section::make('Horário e Quantidade')
                    ->schema([
                        TextEntry::make('feeding_time')
                            ->label('Hora da Alimentação')
                            ->time('H:i'),
                        TextEntry::make('planned_quantity_kg')
                            ->label('Quantidade Planeada')
                            ->numeric(decimalPlaces: 2)
                            ->suffix(' kg'),
                        TextEntry::make('frequency')
                            ->label('Frequência')
                            ->badge()
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'daily' => 'Diária',
                                'weekly' => 'Semanal',
                                'once' => 'Única',
                                default => $state ?? '—',
                            }),
                        TextEntry::make('days_of_week')
                            ->label('Dias da Semana')
                            ->badge()
                            ->formatStateUsing(function ($state): string {
                                $map = [
                                    'monday' => 'Seg',
                                    'tuesday' => 'Ter',
                                    'wednesday' => 'Qua',
                                    'thursday' => 'Qui',
                                    'friday' => 'Sex',
                                    'saturday' => 'Sáb',
                                    'sunday' => 'Dom',
                                ];

                                if (is_array($state)) {
                                    return collect($state)
                                        ->map(fn ($day) => $map[$day] ?? $day)
                                        ->implode(', ');
                                }

                                return $map[$state] ?? (string) $state;
                            })
                            ->placeholder('Todos os dias')
                            ->visible(fn ($record): bool => filled($record->days_of_week)),
                    ])
                    ->columns(2),

                Section::make('Vigência e Registo')
                    ->schema([
                        TextEntry::make('starts_on')
                            ->label('Data de Início')
                            ->date('d/m/Y'),
                        TextEntry::make('ends_on')
                            ->label('Data de Fim')
                            ->date('d/m/Y')
                            ->placeholder('Sem término definido'),
                        TextEntry::make('creator.name')
                            ->label('Criado por')
                            ->placeholder('—'),
                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i'),
                        TextEntry::make('updated_at')
                            ->label('Atualizado em')
                            ->dateTime('d/m/Y H:i'),
                    ])
                    ->columns(2),
            ]);
    }
}
