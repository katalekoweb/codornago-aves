<?php

namespace App\Filament\Resources\Flocks\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class FlockInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação do Lote')
                    ->icon(Heroicon::OutlinedQueueList)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('code')
                            ->label('Código')
                            ->badge()
                            ->color('gray')
                            ->copyable(),

                        TextEntry::make('name')
                            ->label('Nome do Lote')
                            ->weight('bold'),

                        TextEntry::make('status')
                            ->label('Estado')
                            ->badge()
                            ->color(fn (?string $state): string => match ($state) {
                                'active' => 'success',
                                'finished' => 'gray',
                                'sold' => 'info',
                                'archived' => 'warning',
                                default => 'gray',
                            })
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'active' => 'Ativo',
                                'finished' => 'Concluído',
                                'sold' => 'Vendido',
                                'archived' => 'Arquivado',
                                default => $state ?? '—',
                            }),

                        TextEntry::make('farm.name')
                            ->label('Granja / Exploração')
                            ->placeholder('—'),

                        TextEntry::make('birdType.name')
                            ->label('Tipo de Ave')
                            ->placeholder('—'),

                        TextEntry::make('production_purpose')
                            ->label('Finalidade de Produção')
                            ->badge()
                            ->color('info')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'eggs' => 'Ovos / Postura',
                                'meat' => 'Carne / Corte',
                                'dual_purpose' => 'Dupla Aptidão',
                                'breeding' => 'Reprodução',
                                'other' => 'Outra',
                                default => $state ?? '—',
                            }),

                        TextEntry::make('sex')
                            ->label('Sexo')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'mixed' => 'Misto',
                                'female' => 'Fêmeas',
                                'male' => 'Machos',
                                'unknown' => 'Não definido',
                                default => $state ?? '—',
                            }),
                    ]),

                Section::make('Datas e Efetivo')
                    ->icon(Heroicon::OutlinedCalendarDays)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('arrival_date')
                            ->label('Data de Entrada')
                            ->date('d/m/Y'),

                        TextEntry::make('birth_date')
                            ->label('Data de Nascimento')
                            ->date('d/m/Y')
                            ->placeholder('Não definida'),

                        TextEntry::make('expected_sale_date')
                            ->label('Previsão de Saída')
                            ->date('d/m/Y')
                            ->placeholder('Não definida'),

                        TextEntry::make('initial_quantity')
                            ->label('Quantidade Inicial')
                            ->numeric(),

                        TextEntry::make('current_quantity')
                            ->label('Quantidade Atual')
                            ->numeric()
                            ->weight('bold'),

                        TextEntry::make('unit_purchase_price')
                            ->label('Preço Unitário de Compra')
                            ->numeric(decimalPlaces: 2)
                            ->prefix('Kz ')
                            ->placeholder('Não definido'),
                    ]),

                Section::make('Observações e Registo')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('notes')
                            ->label('Notas')
                            ->placeholder('Sem observações')
                            ->columnSpanFull(),

                        TextEntry::make('creator.name')
                            ->label('Criado por')
                            ->placeholder('—'),

                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('updated_at')
                            ->label('Última atualização')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('deleted_at')
                            ->label('Eliminado em')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('Ativo'),
                    ]),
            ]);
    }
}
