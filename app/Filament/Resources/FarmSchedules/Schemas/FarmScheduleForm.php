<?php

namespace App\Filament\Resources\FarmSchedules\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class FarmScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informações do evento')
                    ->description('Defina o título, categoria e estado atual da tarefa.')
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->columns(2)
                    ->schema([
                        TextInput::make('title')
                            ->label('Título')
                            ->placeholder('Ex.: Limpeza do pavilhão norte')
                            ->required()
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Select::make('category')
                            ->label('Categoria')
                            ->options([
                                'cleaning' => 'Limpeza',
                                'egg_collection' => 'Recolha de ovos',
                                'maintenance' => 'Manutenção',
                                'purchase' => 'Compra',
                                'other' => 'Outro',
                            ])
                            ->default('other')
                            ->native(false)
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
                            ->native(false)
                            ->required(),

                        Textarea::make('description')
                            ->label('Descrição')
                            ->placeholder('Detalhes adicionais ou instruções para a equipa...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Section::make('Agendamento e atribuição')
                    ->description('Configure as datas previstas e o responsável pela execução.')
                    ->icon(Heroicon::OutlinedClock)
                    ->schema([
                        Grid::make(3)
                            ->schema([
                                DateTimePicker::make('starts_at')
                                    ->label('Início')
                                    ->seconds(false)
                                    ->native(false)
                                    ->required(),

                                DateTimePicker::make('ends_at')
                                    ->label('Fim')
                                    ->seconds(false)
                                    ->native(false)
                                    ->afterOrEqual('starts_at'),

                                Select::make('assigned_to')
                                    ->label('Responsável')
                                    ->relationship('assignedTo', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->placeholder('Selecionar membro')
                                    ->nullable(),
                            ]),
                    ]),

                Hidden::make('created_by')
                    ->default(fn () => auth()->id())
                    ->dehydrated(true),
            ]);
    }
}
