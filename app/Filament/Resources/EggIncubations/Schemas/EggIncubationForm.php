<?php

namespace App\Filament\Resources\EggIncubations\Schemas;

use App\Models\EggIncubation;
use App\Support\EggStock;
use Carbon\Carbon;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;

class EggIncubationForm
{
    private static function maxAvailable(?EggIncubation $record = null): int
    {
        return EggStock::available(
            ignoreIncubationId: $record?->id,
        );
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('created_by')
                    ->default(fn() => auth()->id())
                    ->dehydrated(),

                Section::make('Identificação e Lotes')
                    ->columns(4)
                    ->schema([

                        TextInput::make('batch_code')
                            ->label('Código da Incubação')
                            ->default(fn(Get $get): string => EggIncubation::generateBatchCode(
                                referenceDate: $get('incubation_start_date')
                                    ? Carbon::parse($get('incubation_start_date'))
                                    : today(),
                            ))
                            ->readOnly()
                            ->dehydrated()
                            ->maxLength(60),

                        TextInput::make('incubator_name')
                            ->label('Incubadora')
                            ->maxLength(120),

                        Select::make('source_flock_id')
                            ->label('Lote de Origem')
                            ->relationship('sourceFlock', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        Select::make('hatched_flock_id')
                            ->label('Lote Gerado (Pintos)')
                            ->relationship('hatchedFlock', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),
                    ]),

                Section::make('Datas e Estado')
                    ->columns(4)
                    ->schema([
                        DatePicker::make('incubation_start_date')
                            ->label('Início da Incubação')
                            ->default(today())
                            ->native(false)
                            ->live()
                            ->afterStateUpdated(function (?string $state, Set $set, Get $get, string $operation): void {
                                if (! filled($state)) {
                                    return;
                                }

                                if (blank($get('expected_hatch_date'))) {
                                    $set('expected_hatch_date', Carbon::parse($state)->addDays(21)->toDateString());
                                }

                                if ($operation === 'create') {
                                    $set('batch_code', EggIncubation::generateBatchCode(
                                        referenceDate: Carbon::parse($state),
                                    ));
                                }
                            })
                            ->required(),

                        DatePicker::make('expected_hatch_date')
                            ->label('Eclosão Prevista')
                            ->default(fn() => today()->addDays(21))
                            ->native(false)
                            ->required(),

                        DatePicker::make('actual_hatch_date')
                            ->label('Eclosão Real')
                            ->native(false)
                            ->nullable(),

                        Select::make('status')
                            ->label('Estado')
                            ->options([
                                'incubating' => 'Em Incubação',
                                'hatched' => 'Eclodido',
                                'cancelled' => 'Cancelado',
                            ])
                            ->default('incubating')
                            ->native(false)
                            ->required(),
                    ]),

                Section::make('Ovos e Resultados da Eclosão')
                    ->columns(4)
                    ->schema([
                        TextInput::make('eggs_incubated')
                            ->label('Ovos Incubados')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->maxValue(fn(?EggIncubation $record): int => self::maxAvailable($record))
                            ->helperText(fn(?EggIncubation $record): string => 'Disponível em stock: ' . number_format(self::maxAvailable($record), 0, ',', ' ') . ' ovos')
                            ->validationMessages([
                                'max' => 'A quantidade não pode exceder os ovos disponíveis em stock (:max ovos).',
                            ])
                            ->required(),

                        TextInput::make('chicks_hatched')
                            ->label('Pintos Nascidos')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        TextInput::make('unhatched_eggs')
                            ->label('Não Eclodidos / Gorados')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        TextInput::make('dead_chicks')
                            ->label('Mortos na Eclosão')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),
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
