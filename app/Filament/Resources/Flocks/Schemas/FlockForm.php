<?php

namespace App\Filament\Resources\Flocks\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class FlockForm
{
    public static function configure(Schema $schema): Schema
    {
        $isAdmin = auth()->user()?->hasRole('admin') ?? false;
        $activeFarmId = session('active_farm_id');

        return $schema
            ->components([
                Section::make('Identificação do Lote')
                    ->description('Dados principais do lote, exploração, espécie/linhagem e finalidade.')
                    ->icon(Heroicon::OutlinedQueueList)
                    ->columns(2)
                    ->schema([
                        Select::make('farm_id')
                            ->label('Granja / Exploração')
                            ->relationship(name: 'farm', titleAttribute: 'name')
                            ->default($activeFarmId)
                            ->searchable()
                            ->preload()
                            ->required()
                            ->visible($isAdmin)
                            ->dehydrated($isAdmin),

                        Select::make('bird_type_id')
                            ->label('Tipo de Ave')
                            ->relationship(
                                name: 'birdType',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query): Builder => $query->where('is_active', true)->orderBy('name'),
                            )
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('code')
                            ->label('Código do Lote')
                            ->placeholder('Ex: LT-2026-001')
                            ->required()
                            ->maxLength(60),

                        TextInput::make('name')
                            ->label('Nome do Lote')
                            ->placeholder('Ex: Lote Codornizes Postura #1')
                            ->required()
                            ->maxLength(150),

                        Select::make('production_purpose')
                            ->label('Finalidade de Produção')
                            ->options([
                                'eggs' => 'Ovos / Postura',
                                'meat' => 'Carne / Corte',
                                'dual_purpose' => 'Dupla Aptidão',
                                'breeding' => 'Reprodução',
                                'other' => 'Outra',
                            ])
                            ->default('other')
                            ->required()
                            ->native(false),

                        Select::make('sex')
                            ->label('Sexo')
                            ->options([
                                'mixed' => 'Misto',
                                'female' => 'Fêmeas',
                                'male' => 'Machos',
                                'unknown' => 'Não definido',
                            ])
                            ->default('unknown')
                            ->required()
                            ->native(false),

                        Select::make('status')
                            ->label('Estado')
                            ->options([
                                'active' => 'Ativo',
                                'finished' => 'Concluído',
                                'sold' => 'Vendido',
                                'archived' => 'Arquivado',
                            ])
                            ->default('active')
                            ->required()
                            ->native(false),
                    ]),

                Section::make('Datas e Efetivo')
                    ->description('Datas de entrada/nascimento, quantidades iniciais e atuais, custo e previsão de saída.')
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->columns(3)
                    ->schema([
                        DatePicker::make('arrival_date')
                            ->label('Data de Entrada')
                            ->displayFormat('d/m/Y')
                            ->native(false)
                            ->required(),

                        DatePicker::make('birth_date')
                            ->label('Data de Nascimento')
                            ->displayFormat('d/m/Y')
                            ->native(false),

                        DatePicker::make('expected_sale_date')
                            ->label('Previsão de Saída / Venda')
                            ->displayFormat('d/m/Y')
                            ->native(false),

                        TextInput::make('initial_quantity')
                            ->label('Quantidade Inicial')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->required(),

                        TextInput::make('current_quantity')
                            ->label('Quantidade Atual')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        TextInput::make('unit_purchase_price')
                            ->label('Preço Unitário de Compra')
                            ->numeric()
                            ->step('0.01')
                            ->minValue(0)
                            ->prefix('Kz'),
                    ]),

                Section::make('Observações')
                    ->icon(Heroicon::OutlinedDocumentText)
                    ->schema([
                        Textarea::make('notes')
                            ->label('Notas do Lote')
                            ->placeholder('Observações sobre origem, vacinação inicial, alojamento ou condições...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
