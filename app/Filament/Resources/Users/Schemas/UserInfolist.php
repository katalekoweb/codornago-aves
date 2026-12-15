<?php

namespace App\Filament\Resources\Users\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class UserInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Dados do Utilizador')
                    ->icon(Heroicon::OutlinedUser)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nome Completo')
                            ->weight('bold'),

                        TextEntry::make('email')
                            ->label('Endereço de Email')
                            ->copyable(),

                        TextEntry::make('email_verified_at')
                            ->label('Email Verificado em')
                            ->dateTime('d/m/Y H:i')
                            ->placeholder('Não verificado'),

                        IconEntry::make('is_verified')
                            ->label('Conta Verificada')
                            ->boolean()
                            ->getStateUsing(fn ($record): bool => filled($record->email_verified_at)),
                    ]),

                Section::make('Perfis Atribuídos')
                    ->icon(Heroicon::OutlinedShieldCheck)
                    ->schema([
                        TextEntry::make('roles.name')
                            ->label('Perfis')
                            ->badge()
                            ->color('info')
                            ->placeholder('Nenhum perfil atribuído'),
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
