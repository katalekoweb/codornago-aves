<?php

namespace App\Filament\Resources\FeedingRecords\Schemas;

use App\Models\FeedingSchedule;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class FeedingRecordForm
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
                                modifyQueryUsing: function (Builder $query, Get $get) {
                                    $farmId = $get('farm_id');

                                    if ($farmId) {
                                        $query->where('farm_id', $farmId);
                                    }
                                },
                            )
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required(),
                        Select::make('feed_id')
                            ->label('Ração')
                            ->relationship(
                                name: 'feed',
                                titleAttribute: 'name',
                                modifyQueryUsing: function (Builder $query, Get $get) {
                                    $farmId = $get('farm_id');

                                    $query->where('is_active', true);

                                    if ($farmId) {
                                        $query->where('farm_id', $farmId);
                                    }
                                },
                            )
                            ->searchable()
                            ->preload()
                            ->live()
                            ->required(),
                        Select::make('feeding_schedule_id')
                            ->label('Horário Planeado')
                            ->relationship(
                                name: 'feedingSchedule',
                                titleAttribute: 'name',
                                modifyQueryUsing: function (Builder $query, Get $get) {
                                    $farmId = $get('farm_id');
                                    $flockId = $get('flock_id');
                                    $feedId = $get('feed_id');

                                    if ($farmId) {
                                        $query->where('farm_id', $farmId);
                                    }

                                    if ($flockId) {
                                        $query->where('flock_id', $flockId);
                                    }

                                    if ($feedId) {
                                        $query->where('feed_id', $feedId);
                                    }
                                },
                            )
                            ->getOptionLabelFromRecordUsing(function (FeedingSchedule $record): string {
                                $time = $record->feeding_time
                                    ? substr((string) $record->feeding_time, 0, 5)
                                    : '';
                                $label = $record->name ?: 'Horário';

                                return $time ? "{$time} — {$label}" : $label;
                            })
                            ->searchable()
                            ->preload()
                            ->helperText('Opcional. Associa este registo a um horário previsto.'),
                    ])
                    ->columns(2),

                Section::make('Execução e Observações')
                    ->schema([
                        DateTimePicker::make('fed_at')
                            ->label('Data e Hora')
                            ->default(now())
                            ->seconds(false)
                            ->required(),
                        TextInput::make('quantity_kg')
                            ->label('Quantidade Fornecida (kg)')
                            ->required()
                            ->numeric()
                            ->minValue(0.01)
                            ->step(0.01)
                            ->suffix('kg'),
                        Textarea::make('notes')
                            ->label('Observações')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
            ]);
    }
}
