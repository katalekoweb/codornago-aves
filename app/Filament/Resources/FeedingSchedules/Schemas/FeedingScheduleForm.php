<?php

namespace App\Filament\Resources\FeedingSchedules\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\TimePicker;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class FeedingScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Exploração, Lote e Ração')
                    ->schema([
                        Select::make('farm_id')
                            ->label('Exploração')
                            ->relationship('farm', 'name')
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required(),
                        Select::make('flock_id')
                            ->label('Lote')
                            ->relationship(
                                name: 'flock',
                                titleAttribute: 'name',
                                modifyQueryUsing: function ($query, Get $get) {
                                    $farmId = $get('farm_id');

                                    if ($farmId) {
                                        $query->where('farm_id', $farmId);
                                    }
                                },
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('feed_id')
                            ->label('Ração')
                            ->relationship(
                                name: 'feed',
                                titleAttribute: 'name',
                                modifyQueryUsing: function ($query, Get $get) {
                                    $farmId = $get('farm_id');

                                    $query->where('is_active', true);

                                    if ($farmId) {
                                        $query->where('farm_id', $farmId);
                                    }
                                },
                            )
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->label('Nome / Designação')
                            ->placeholder('Ex.: Alimentação da manhã')
                            ->maxLength(255),
                    ])
                    ->columns(2),

                Section::make('Horário e Quantidade')
                    ->schema([
                        TimePicker::make('feeding_time')
                            ->label('Hora da Alimentação')
                            ->seconds(false)
                            ->required(),
                        TextInput::make('planned_quantity_kg')
                            ->label('Quantidade Planeada (kg)')
                            ->required()
                            ->numeric()
                            ->minValue(0.01)
                            ->step(0.01)
                            ->suffix('kg'),
                        Select::make('frequency')
                            ->label('Frequência')
                            ->options([
                                'daily' => 'Diária',
                                'weekly' => 'Semanal (dias específicos)',
                                'once' => 'Única',
                            ])
                            ->default('daily')
                            ->live()
                            ->required(),
                        Toggle::make('is_active')
                            ->label('Ativo')
                            ->default(true)
                            ->required(),
                        CheckboxList::make('days_of_week')
                            ->label('Dias da Semana')
                            ->options([
                                'monday' => 'Segunda-feira',
                                'tuesday' => 'Terça-feira',
                                'wednesday' => 'Quarta-feira',
                                'thursday' => 'Quinta-feira',
                                'friday' => 'Sexta-feira',
                                'saturday' => 'Sábado',
                                'sunday' => 'Domingo',
                            ])
                            ->columns(4)
                            ->visible(fn (Get $get): bool => $get('frequency') === 'weekly')
                            ->required(fn (Get $get): bool => $get('frequency') === 'weekly')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),

                Section::make('Período de Vigência')
                    ->schema([
                        DatePicker::make('starts_on')
                            ->label('Data de Início')
                            ->default(now())
                            ->required(),
                        DatePicker::make('ends_on')
                            ->label('Data de Fim')
                            ->afterOrEqual('starts_on')
                            ->helperText('Opcional. Deixa vazio se não tiver data de término.'),
                    ])
                    ->columns(2),
            ]);
    }
}
