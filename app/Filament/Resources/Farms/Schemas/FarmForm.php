<?php

namespace App\Filament\Resources\Farms\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class FarmForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação da Granja')
                    ->description('Dados principais, tipo de exploração, proprietário e estado.')
                    ->icon(Heroicon::OutlinedBuildingOffice2)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nome da Granja')
                            ->placeholder('Ex: Aviário do Planalto')
                            ->required()
                            ->maxLength(255),

                        Select::make('type')
                            ->label('Tipo de Exploração')
                            ->options([
                                'individual' => 'Individual',
                                'organization' => 'Organização',
                            ])
                            ->default('individual')
                            ->required()
                            ->native(false),
                            
                        Select::make('country_id')
                            ->label('País')
                            ->relationship(name: 'country', titleAttribute: 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('owner_id')
                            ->label('Proprietário')
                            ->relationship(name: 'owner', titleAttribute: 'name')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->placeholder('Selecionar proprietário'),

                        Select::make('status')
                            ->label('Estado')
                            ->options([
                                'active' => 'Ativa',
                                'inactive' => 'Inativa',
                                'suspended' => 'Suspensa',
                            ])
                            ->default('active')
                            ->required()
                            ->native(false),

                        TextInput::make('tax_number')
                            ->label('NIF / Identificação Fiscal')
                            ->placeholder('Ex: 5000123456')
                            ->maxLength(50),
                    ]),

                Section::make('Contactos e Localização')
                    ->description('Informações de contacto, morada e notas adicionais.')
                    ->icon(Heroicon::OutlinedMapPin)
                    ->columns(2)
                    ->schema([
                        TextInput::make('email')
                            ->label('Endereço de Email')
                            ->placeholder('contacto@granja.ao')
                            ->email()
                            ->maxLength(255),

                        TextInput::make('phone')
                            ->label('Telefone')
                            ->placeholder('+244 923 000 000')
                            ->tel()
                            ->maxLength(30),

                        TextInput::make('address')
                            ->label('Morada / Localização')
                            ->placeholder('Ex: Estrada da Quipeio, Km 12')
                            ->maxLength(255)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Descrição / Observações')
                            ->placeholder('Detalhes sobre capacidade, tipo de aves ou notas operacionais...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
