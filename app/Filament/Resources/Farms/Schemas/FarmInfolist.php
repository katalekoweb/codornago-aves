<?php

namespace App\Filament\Resources\Farms\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class FarmInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação da Granja')
                    ->icon(Heroicon::OutlinedBuildingOffice2)
                    ->columns(3)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nome da Granja')
                            ->weight('bold'),

                        TextEntry::make('type')
                            ->label('Tipo de Exploração')
                            ->badge()
                            ->color('gray')
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'individual' => 'Individual',
                                'company' => 'Empresa',
                                'cooperative' => 'Cooperativa',
                                default => $state ?? '—',
                            }),

                        TextEntry::make('status')
                            ->label('Estado')
                            ->badge()
                            ->color(fn (?string $state): string => match ($state) {
                                'active' => 'success',
                                'inactive' => 'gray',
                                'suspended' => 'danger',
                                default => 'info',
                            })
                            ->formatStateUsing(fn (?string $state): string => match ($state) {
                                'active' => 'Ativa',
                                'inactive' => 'Inativa',
                                'suspended' => 'Suspensa',
                                default => $state ?? '—',
                            }),

                        TextEntry::make('country.name')
                            ->label('País')
                            ->placeholder('—'),

                        TextEntry::make('owner.name')
                            ->label('Proprietário')
                            ->placeholder('Não definido'),

                        TextEntry::make('tax_number')
                            ->label('NIF / Identificação Fiscal')
                            ->placeholder('Não definido')
                            ->copyable(),
                    ]),

                Section::make('Contactos e Localização')
                    ->icon(Heroicon::OutlinedMapPin)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('email')
                            ->label('Email')
                            ->placeholder('Não definido')
                            ->copyable(),

                        TextEntry::make('phone')
                            ->label('Telefone')
                            ->placeholder('Não definido'),

                        TextEntry::make('address')
                            ->label('Morada / Localização')
                            ->placeholder('Não definida')
                            ->columnSpanFull(),

                        TextEntry::make('description')
                            ->label('Descrição / Observações')
                            ->placeholder('Sem observações')
                            ->columnSpanFull(),
                    ]),

                Section::make('Registo')
                    ->columns(3)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Criada em')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('updated_at')
                            ->label('Última atualização')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('deleted_at')
                            ->label('Eliminada em')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('Ativa'),
                    ]),
            ]);
    }
}
