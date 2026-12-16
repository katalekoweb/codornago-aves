<?php

namespace App\Filament\Resources\EggProductionRecords\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class EggProductionRecordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('created_by')
                    ->default(fn () => auth()->id())
                    ->dehydrated(),

                Section::make('Identificação e Data')
                    ->columns(3)
                    ->schema([
                        Select::make('farm_id')
                            ->label('Exploração')
                            ->relationship('farm', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('flock_id')
                            ->label('Lote')
                            ->relationship('flock', 'name') // ajusta para o campo visível do lote (ex.: 'code' ou 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        DatePicker::make('production_date')
                            ->label('Data de Produção')
                            ->default(today())
                            ->native(false)
                            ->required(),
                    ]),

                Section::make('Contagem de Ovos')
                    ->columns(4)
                    ->schema([
                        TextInput::make('eggs_collected')
                            ->label('Ovos Recolhidos')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->required()
                            ->live(),

                        TextInput::make('broken_eggs')
                            ->label('Ovos Partidos')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required()
                            ->live(),

                        TextInput::make('rejected_eggs')
                            ->label('Ovos Rejeitados')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required()
                            ->live()
                            ->rule(function (Get $get): \Closure {
                                return function (string $attribute, mixed $value, \Closure $fail) use ($get): void {
                                    $collected = (int) ($get('eggs_collected') ?? 0);
                                    $broken = (int) ($get('broken_eggs') ?? 0);
                                    $rejected = (int) ($value ?? 0);

                                    if ($broken + $rejected > $collected) {
                                        $fail('A soma de ovos partidos e rejeitados não pode exceder os ovos recolhidos.');
                                    }
                                };
                            }),

                        TextInput::make('good_eggs_preview')
                            ->label('Ovos Aproveitáveis (Est.)')
                            ->disabled()
                            ->dehydrated(false)
                            ->formatStateUsing(fn (Get $get): int => max(
                                0,
                                (int) ($get('eggs_collected') ?? 0)
                                - (int) ($get('broken_eggs') ?? 0)
                                - (int) ($get('rejected_eggs') ?? 0)
                            )),
                    ]),

                Section::make('Observações')
                    ->schema([
                        Textarea::make('notes')
                            ->label('Notas')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
