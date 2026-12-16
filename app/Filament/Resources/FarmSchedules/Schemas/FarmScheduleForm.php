<?php

namespace App\Filament\Resources\FarmSchedules\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class FarmScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('farm_id')
                    ->label('Exploração')
                    ->relationship('farm', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),

                TextInput::make('title')
                    ->label('Título')
                    ->required()
                    ->maxLength(255),

                Select::make('category')
                    ->label('Categoria')
                    ->options([
                        'feeding' => 'Alimentação',
                        'vaccination' => 'Vacinação',
                        'management' => 'Maneio',
                        'maintenance' => 'Manutenção',
                        'other' => 'Outro',
                    ])
                    ->default('other')
                    ->required(),

                Select::make('status')
                    ->label('Estado')
                    ->options([
                        'pending' => 'Pendente',
                        'in_progress' => 'Em curso',
                        'completed' => 'Concluído',
                        'cancelled' => 'Cancelado',
                    ])
                    ->default('pending')
                    ->required(),

                DateTimePicker::make('starts_at')
                    ->label('Início')
                    ->required(),

                DateTimePicker::make('ends_at')
                    ->label('Fim')
                    ->afterOrEqual('starts_at'),

                Select::make('assigned_to')
                    ->label('Responsável')
                    ->relationship('assignedTo', 'name')
                    ->searchable()
                    ->preload()
                    ->nullable(),

                Hidden::make('created_by')
                    ->default(fn () => auth()->id())
                    ->dehydrated(true),

                Textarea::make('description')
                    ->label('Descrição')
                    ->rows(3)
                    ->columnSpanFull(),
            ]);
    }
}
