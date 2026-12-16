<?php

namespace App\Filament\Resources\VaccinationRecords\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class VaccinationRecordInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação')
                    ->icon(Heroicon::OutlinedBeaker)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('farm.name')
                            ->label('Exploração'),

                        TextEntry::make('flock.name')
                            ->label('Lote'),

                        TextEntry::make('vaccine.name')
                            ->label('Vacina'),

                        TextEntry::make('vaccinationSchedule.scheduled_date')
                            ->label('Agenda associada')
                            ->date('d/m/Y')
                            ->placeholder('Aplicação avulsa'),
                    ]),

                Section::make('Dados da aplicação')
                    ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('administered_at')
                            ->label('Data e hora da aplicação')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('administered_by')
                            ->label('Aplicada por')
                            ->placeholder('—'),

                        TextEntry::make('quantity_vaccinated')
                            ->label('Quantidade vacinada')
                            ->numeric()
                            ->suffix(' aves'),

                        TextEntry::make('dosage')
                            ->label('Dosagem aplicada')
                            ->placeholder('—'),

                        TextEntry::make('next_vaccination_date')
                            ->label('Próxima vacinação / reforço')
                            ->date('d/m/Y')
                            ->badge()
                            ->color('info')
                            ->placeholder('Sem reforço agendado'),

                        TextEntry::make('createdBy.name')
                            ->label('Registado por')
                            ->placeholder('—'),

                        TextEntry::make('notes')
                            ->label('Observações')
                            ->placeholder('Sem observações.')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
