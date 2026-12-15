<?php

namespace App\Filament\Resources\Roles\Schemas;

use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\Rules\Unique;
use Spatie\Permission\Models\Permission;

class RoleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detalhes do Perfil')
                    ->description('Define o nome do perfil e o guard de autenticação associado.')
                    ->icon(Heroicon::OutlinedShieldCheck)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nome do Perfil')
                            ->placeholder('Ex: Administrador')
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
                            ->live()
                            ->native(false),
                    ]),

                Section::make('Permissões do Perfil')
                    ->description('Seleciona as permissões atribuídas a este perfil.')
                    ->icon(Heroicon::OutlinedKey)
                    ->schema([
                        CheckboxList::make('permissions')
                            ->label('Permissões')
                            ->relationship(
                                name: 'permissions',
                                titleAttribute: 'name',
                                modifyQueryUsing: fn (Builder $query, callable $get): Builder => $query
                                    ->where('guard_name', $get('guard_name') ?? config('auth.defaults.guard', 'web'))
                                    ->orderBy('name'),
                            )
                            ->getOptionLabelFromRecordUsing(fn (Permission $record): string => $record->name)
                            ->searchable()
                            ->bulkToggleable()
                            ->columns([
                                'default' => 1,
                                'sm' => 2,
                                'md' => 3,
                            ])
                            ->gridDirection('row'),
                    ]),
            ]);
    }
}
