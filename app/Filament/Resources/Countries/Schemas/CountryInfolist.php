<?php

namespace App\Filament\Resources\Countries\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CountryInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação do País')
                    ->icon(Heroicon::OutlinedGlobeAlt)
                    ->columns(4)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nome do País')
                            ->weight('bold')
                            ->columnSpan(2),

                        TextEntry::make('iso2')
                            ->label('Código ISO 2')
                            ->badge()
                            ->color('gray'),

                        TextEntry::make('iso3')
                            ->label('Código ISO 3')
                            ->badge()
                            ->color('gray'),

                        TextEntry::make('phone_code')
                            ->label('Indicativo Telefónico')
                            ->placeholder('Não definido'),

                        IconEntry::make('is_active')
                            ->label('Ativo')
                            ->boolean(),
                    ]),

                Section::make('Configuração Monetária')
                    ->icon(Heroicon::OutlinedBanknotes)
                    ->columns(4)
                    ->schema([
                        TextEntry::make('currency_name')
                            ->label('Nome da Moeda')
                            ->columnSpan(2),

                        TextEntry::make('currency_code')
                            ->label('Código ISO')
                            ->badge()
                            ->color('info'),

                        TextEntry::make('currency_symbol')
                            ->label('Símbolo')
                            ->badge()
                            ->color('success'),

                        TextEntry::make('currency_decimal_places')
                            ->label('Casas Decimais'),
                    ]),

                Section::make('Registo')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Criado em')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('updated_at')
                            ->label('Última atualização')
                            ->dateTime('d/m/Y H:i'),
                    ]),
            ]);
    }
}
