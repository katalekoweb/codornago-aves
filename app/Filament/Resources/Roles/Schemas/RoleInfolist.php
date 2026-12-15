<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class RoleInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes do Perfil')
                    ->icon(Heroicon::OutlinedShieldCheck)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nome do Perfil')
                            ->weight('bold'),

                        TextEntry::make('guard_name')
                            ->label('Guard')
                            ->badge()
                            ->color('info'),
                    ]),

                Section::make('Permissões Atribuídas')
                    ->icon(Heroicon::OutlinedKey)
                    ->schema([
                        TextEntry::make('permissions.name')
                            ->label('Permissões')
                            ->badge()
                            ->color('success')
                            ->placeholder('Nenhuma permissão atribuída'),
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
