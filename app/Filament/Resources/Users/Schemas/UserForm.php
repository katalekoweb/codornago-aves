<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dados do Utilizador')
                    ->description('Informações de identificação, acesso e verificação da conta.')
                    ->icon(Heroicon::OutlinedUser)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nome Completo')
                            ->placeholder('Ex: João Silva')
                            ->required()
                            ->maxLength(255),

                        TextInput::make('email')
                            ->label('Endereço de Email')
                            ->placeholder('utilizador@exemplo.com')
                            ->email()
                            ->required()
                            ->maxLength(255)
                            ->unique(ignoreRecord: true),

                        TextInput::make('password')
                            ->label('Palavra-passe')
                            ->password()
                            ->revealable()
                            ->rule(Password::default())
                            ->dehydrateStateUsing(fn (?string $state): ?string => filled($state) ? Hash::make($state) : null)
                            ->dehydrated(fn (?string $state): bool => filled($state))
                            ->required(fn (string $operation): bool => $operation === 'create')
                            ->helperText(fn (string $operation): ?string => $operation === 'edit'
                                ? 'Deixa em branco para manter a palavra-passe atual.'
                                : null),

                        DateTimePicker::make('email_verified_at')
                            ->label('Email Verificado em')
                            ->displayFormat('d/m/Y H:i')
                            ->native(false),
                    ]),

                Section::make('Granja, Perfis e Permissões')
                    ->description('Associa o utilizador a uma granja/aviário (opcional para acesso global) e define os perfis.')
                    ->icon(Heroicon::OutlinedBuildingOffice2)
                    ->columns(2)
                    ->schema([
                        Select::make('farm_id')
                            ->label('Granja / Aviário')
                            ->relationship(name: 'farm', titleAttribute: 'name')
                            ->searchable()
                            ->preload()
                            ->nullable()
                            ->placeholder('Acesso global / Sem granja fixa')
                            ->helperText('Deixa vazio caso o utilizador opere em todas as granjas ou na administração geral.'),

                        Select::make('roles')
                            ->label('Perfis')
                            ->relationship(name: 'roles', titleAttribute: 'name')
                            ->multiple()
                            ->preload()
                            ->searchable(),
                    ]),
            ]);
    }
}
