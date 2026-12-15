<?php

namespace App\Filament\Resources\Activities\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class ActivityForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informação do Evento')
                    ->icon(Heroicon::OutlinedClipboardDocumentList)
                    ->columns(3)
                    ->schema([
                        TextInput::make('log_name')
                            ->label('Canal de Log')
                            ->disabled(),

                        TextInput::make('event')
                            ->label('Evento')
                            ->disabled(),

                        TextInput::make('batch_uuid')
                            ->label('Lote (Batch UUID)')
                            ->disabled(),

                        Textarea::make('description')
                            ->label('Descrição')
                            ->required()
                            ->disabled()
                            ->columnSpanFull(),
                    ]),

                Section::make('Alvo e Autor')
                    ->icon(Heroicon::OutlinedUserCircle)
                    ->columns(2)
                    ->schema([
                        TextInput::make('subject_type')
                            ->label('Tipo de Registo Afetado')
                            ->disabled(),

                        TextInput::make('subject_id')
                            ->label('ID do Registo Afetado')
                            ->numeric()
                            ->disabled(),

                        TextInput::make('causer_type')
                            ->label('Tipo de Autor')
                            ->disabled(),

                        TextInput::make('causer_id')
                            ->label('ID do Autor')
                            ->numeric()
                            ->disabled(),
                    ]),

                Section::make('Dados e Alterações')
                    ->icon(Heroicon::OutlinedCodeBracketSquare)
                    ->schema([
                        KeyValue::make('properties.attributes')
                            ->label('Novos Valores')
                            ->disabled(),

                        KeyValue::make('properties.old')
                            ->label('Valores Anteriores')
                            ->disabled(),

                        Textarea::make('properties')
                            ->label('Propriedades Completas (JSON)')
                            ->formatStateUsing(fn ($state): string => is_array($state)
                                ? json_encode($state, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE)
                                : (string) $state)
                            ->rows(6)
                            ->disabled()
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
