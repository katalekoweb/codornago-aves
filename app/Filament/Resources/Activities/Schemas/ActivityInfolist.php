<?php

namespace App\Filament\Resources\Activities\Schemas;

use Filament\Infolists\Components\KeyValueEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Spatie\Activitylog\Models\Activity;

class ActivityInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Resumo da Atividade')
                    ->icon(Heroicon::OutlinedClipboardDocumentList)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('log_name')
                            ->label('Canal de Log')
                            ->badge()
                            ->color('gray')
                            ->placeholder('default'),

                        TextEntry::make('event')
                            ->label('Evento')
                            ->badge()
                            ->color(fn (?string $state): string => match ($state) {
                                'created' => 'success',
                                'updated' => 'warning',
                                'deleted' => 'danger',
                                default => 'info',
                            })
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'created' => 'Criado',
                                'updated' => 'Atualizado',
                                'deleted' => 'Eliminado',
                                default => $state ?? '—',
                            }),

                        TextEntry::make('created_at')
                            ->label('Data / Hora')
                            ->dateTime('d/m/Y H:i:s'),

                        TextEntry::make('description')
                            ->label('Descrição')
                            ->weight('bold')
                            ->columnSpanFull(),
                    ]),

                Section::make('Registo Afetado e Autor')
                    ->icon(Heroicon::OutlinedUserCircle)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('subject_type')
                            ->label('Tipo de Registo')
                            ->formatStateUsing(fn (?string $state): string => $state ? class_basename($state) : '—')
                            ->helperText(fn (Activity $record): ?string => $record->subject_type),

                        TextEntry::make('subject_id')
                            ->label('ID do Registo')
                            ->placeholder('—'),

                        TextEntry::make('causer.name')
                            ->label('Autor')
                            ->placeholder('Sistema'),

                        TextEntry::make('causer_type')
                            ->label('Tipo de Autor')
                            ->formatStateUsing(fn (?string $state): string => $state
                                ? class_basename($state) . ($state ? " (#{$state})" : '')
                                : 'Sistema')
                            ->formatStateUsing(fn (?string $state, Activity $record): string => $state
                                ? class_basename($state) . ($record->causer_id ? " #{$record->causer_id}" : '')
                                : 'Sistema'),
                    ]),

                Section::make('Alterações de Atributos')
                    ->icon(Heroicon::OutlinedArrowsRightLeft)
                    ->columns(2)
                    ->schema([
                        KeyValueEntry::make('properties.attributes')
                            ->label('Valores Atuais / Novos')
                            ->keyLabel('Campo')
                            ->valueLabel('Valor'),

                        KeyValueEntry::make('properties.old')
                            ->label('Valores Anteriores')
                            ->keyLabel('Campo')
                            ->valueLabel('Valor'),
                    ]),

                Section::make('JSON Completo das Propriedades')
                    ->icon(Heroicon::OutlinedCodeBracketSquare)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('properties')
                            ->label('Propriedades')
                            ->formatStateUsing(fn ($state): string => is_array($state)
                                ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                                : (string) $state)
                            ->copyable()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
