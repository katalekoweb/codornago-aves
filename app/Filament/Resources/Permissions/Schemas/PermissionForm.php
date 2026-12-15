<?php

namespace App\Filament\Resources\Permissions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Validation\Rules\Unique;

class PermissionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes da Permissão')
                    ->description('Define o identificador da permissão e o guard de autenticação associado.')
                    ->icon(Heroicon::OutlinedKey)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nome da Permissão')
                            ->placeholder('Ex: countries.create')
                            ->helperText('Usa um padrão claro, como recurso.ação (ex: users.view, posts.edit).')
                            ->required()
                            ->maxLength(255)
                            ->unique(
                                ignoreRecord: true,
                                modifyRuleUsing: fn (Unique $rule, callable $get): Unique => $rule->where(
                                    'guard_name',
                                    $get('guard_name') ?? config('auth.defaults.guard', 'web')
                                ),
                            ),

                        Select::make('guard_name')
                            ->label('Guard')
                            ->options(function (): array {
                                $guards = array_keys(config('auth.guards', ['web' => []]));

                                return array_combine($guards, $guards);
                            })
                            ->default(config('auth.defaults.guard', 'web'))
                            ->required()
                            ->native(false),
                    ]),
            ]);
    }
}
