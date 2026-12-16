<?php

namespace App\Filament\Resources\Vaccines\Schemas;

use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VaccineForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome')
                    ->required()
                    ->maxLength(255),

                TextInput::make('manufacturer')
                    ->label('Fabricante')
                    ->maxLength(255),

                TextInput::make('disease_prevented')
                    ->label('Doença prevenida')
                    ->maxLength(255),

                TextInput::make('administration_method')
                    ->label('Via de administração')
                    ->maxLength(255),

                Textarea::make('recommended_dosage')
                    ->label('Dosagem recomendada')
                    ->rows(3)
                    ->columnSpanFull(),

                Textarea::make('description')
                    ->label('Descrição')
                    ->rows(3)
                    ->columnSpanFull(),

                Toggle::make('is_active')
                    ->label('Ativa')
                    ->default(true)
                    ->required(),
            ]);
    }
}
