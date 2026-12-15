<?php

namespace App\Filament\Resources\Permissions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PermissionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes da Permissão')
                    ->icon(Heroicon::OutlinedKey)
                    ->columns(2)
                    ->schema([
                        TextEntry::make('name')
                            ->label('Nome da Permissão')
                            ->weight('bold')
                            ->copyable(),

                        TextEntry::make('guard_name')
                            ->label('Guard')
                            ->badge()
                            ->color('info'),
                    ]),

                Section::make('Perfis Associados')
                    ->icon(Heroicon::OutlinedShieldCheck)
                    ->schema([
                        TextEntry::make('roles.name')
                            ->label('Perfis')
                            ->badge()
                            ->color('success')
                            ->placeholder('Nenhuma permissão atribuída a perfis'),
                    ]),

                Section::make('Registo')
                    ->columns(2)
                    ->collapsed()
                    ->schema([
                        TextEntry::make('created_at')
                            ->label('Criada em')
                            ->dateTime('d/m/Y H:i'),

                        TextEntry::make('updated_at')
                            ->label('Última atualização')
                            ->dateTime('d/m/Y H:i'),
                    ]),
            ]);
    }
}
