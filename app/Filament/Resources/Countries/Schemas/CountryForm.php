<?php

namespace App\Filament\Resources\Countries\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class CountryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação do País')
                    ->description('Informações gerais e códigos internacionais ISO.')
                    ->icon(Heroicon::OutlinedGlobeAlt)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nome do País')
                            ->placeholder('Ex: Angola')
                            ->required()
                            ->maxLength(120)
                            ->columnSpanFull(),

                        TextInput::make('iso2')
                            ->label('Código ISO 2')
                            ->placeholder('AO')
                            ->required()
                            ->length(2)
                            ->extraInputAttributes(['style' => 'text-transform: uppercase'])
                            ->dehydrateStateUsing(fn (?string $state): ?string => $state ? strtoupper($state) : null)
                            ->unique(ignoreRecord: true),

                        TextInput::make('iso3')
                            ->label('Código ISO 3')
                            ->placeholder('AGO')
                            ->required()
                            ->length(3)
                            ->extraInputAttributes(['style' => 'text-transform: uppercase'])
                            ->dehydrateStateUsing(fn (?string $state): ?string => $state ? strtoupper($state) : null)
                            ->unique(ignoreRecord: true),

                        TextInput::make('phone_code')
                            ->label('Indicativo Telefónico')
                            ->placeholder('+244')
                            ->tel()
                            ->maxLength(10),

                        Toggle::make('is_active')
                            ->label('País Ativo')
                            ->helperText('Define se o país está disponível no sistema.')
                            ->default(true)
                            ->inline(false),
                    ]),

                Section::make('Configuração Monetária')
                    ->description('Dados da moeda oficial e formatação de valores.')
                    ->icon(Heroicon::OutlinedBanknotes)
                    ->columns(2)
                    ->schema([
                        TextInput::make('currency_name')
                            ->label('Nome da Moeda')
                            ->placeholder('Ex: Kwanza Angolano')
                            ->required()
                            ->maxLength(80),

                        TextInput::make('currency_code')
                            ->label('Código da Moeda (ISO)')
                            ->placeholder('AOA')
                            ->required()
                            ->length(3)
                            ->extraInputAttributes(['style' => 'text-transform: uppercase'])
                            ->dehydrateStateUsing(fn (?string $state): ?string => $state ? strtoupper($state) : null),

                        TextInput::make('currency_symbol')
                            ->label('Símbolo da Moeda')
                            ->placeholder('Kz')
                            ->required()
                            ->maxLength(10),

                        TextInput::make('currency_decimal_places')
                            ->label('Casas Decimais')
                            ->numeric()
                            ->default(2)
                            ->minValue(0)
                            ->maxValue(6)
                            ->required(),
                    ]),
            ]);
    }
}
