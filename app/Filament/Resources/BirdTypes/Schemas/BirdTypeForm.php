<?php

namespace App\Filament\Resources\BirdTypes\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class BirdTypeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identificação do Tipo de Ave')
                    ->description('Define a espécie/linhagem comercial, nome científico e disponibilidade.')
                    ->icon(Heroicon::OutlinedSparkles)
                    ->columns(2)
                    ->schema([
                        TextInput::make('name')
                            ->label('Nome')
                            ->placeholder('Ex: Codorniz Japonesa / Frango de Corte')
                            ->required()
                            ->maxLength(150),

                        TextInput::make('scientific_name')
                            ->label('Nome Científico')
                            ->placeholder('Ex: Coturnix japonica / Gallus gallus domesticus')
                            ->maxLength(150),

                        FileUpload::make('image')
                            ->label('Imagem')
                            ->image()
                            ->directory('bird-types')
                            ->imageEditor()
                            ->nullable(),

                        Toggle::make('is_active')
                            ->label('Ativo')
                            ->helperText('Indica se este tipo de ave está disponível para novos lotes.')
                            ->default(true)
                            ->required()
                            ->inline(false)
                            ->columnSpanFull(),

                        Textarea::make('description')
                            ->label('Descrição / Observações')
                            ->placeholder('Características principais, aptidão (ovos, carne, dupla aptidão), ciclo médio...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
