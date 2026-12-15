<?php

namespace App\Filament\Resources\FlockDailyRecords\Schemas;

use App\Models\Flock;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class FlockDailyRecordForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = auth()->user();
        $isAdmin = $user?->hasRole('admin') ?? false;
        $activeFarmId = $user?->farm_id;
        $showFarmSelect = $isAdmin && empty($activeFarmId);

        return $schema
            ->components([
                Section::make('Identificação e Data do Registo')
                    ->description('Seleciona o lote, a data do controlo e o número de aves vivas registadas.')
                    ->icon(Heroicon::OutlinedClipboardDocumentList)
                    ->columns(2)
                    ->schema([
                        Select::make('farm_id')
                            ->label('Granja / Exploração')
                            ->relationship(name: 'farm', titleAttribute: 'name')
                            ->searchable()
                            ->preload()
                            ->required($showFarmSelect)
                            ->visible($showFarmSelect)
                            ->dehydrated($showFarmSelect),

                        Select::make('flock_id')
                            ->label('Lote')
                            ->relationship(
                                name: 'flock',
                                titleAttribute: 'name',
                                modifyQueryUsing: function (Builder $query) use ($activeFarmId): Builder {
                                    if ($activeFarmId) {
                                        $query->where('farm_id', $activeFarmId);
                                    }

                                    return $query->orderBy('name');
                                },
                            )
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (?string $state, callable $set): void {
                                if (! $state) {
                                    return;
                                }

                                $flock = Flock::query()->withoutGlobalScopes()->find($state);
                                if ($flock) {
                                    $set('quantity_alive', (int) $flock->current_quantity);
                                }
                            })
                            ->required(),

                        DatePicker::make('record_date')
                            ->label('Data do Registo')
                            ->default(today())
                            ->displayFormat('d/m/Y')
                            ->native(false)
                            ->required(),

                        TextInput::make('quantity_alive')
                            ->label('Aves Vivas')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->required(),
                    ]),

                Section::make('Consumo, Peso e Ambiente')
                    ->description('Métricas diárias de água, peso médio corporal e temperatura do alojamento.')
                    ->icon(Heroicon::OutlinedScale)
                    ->columns(3)
                    ->schema([
                        TextInput::make('water_consumed_liters')
                            ->label('Água Consumida (L)')
                            ->numeric()
                            ->step('0.01')
                            ->minValue(0)
                            ->suffix('L'),

                        TextInput::make('average_weight_kg')
                            ->label('Peso Médio (kg)')
                            ->numeric()
                            ->step('0.001')
                            ->minValue(0)
                            ->suffix('kg'),

                        TextInput::make('temperature_celsius')
                            ->label('Temperatura (°C)')
                            ->numeric()
                            ->step('0.1')
                            ->suffix('°C'),
                    ]),

                Section::make('Observações')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->schema([
                        Textarea::make('notes')
                            ->label('Observações Diárias')
                            ->placeholder('Comportamento das aves, ventilação, ocorrências no galpão...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
