<?php

namespace App\Filament\Resources\EggConsumptions\Schemas;

use App\Models\EggConsumption;
use App\Support\EggStock;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class EggConsumptionForm
{
    private static function maxAvailable(?EggConsumption $record = null): int
    {
        return EggStock::available(
            ignoreConsumptionId: $record?->id,
        );
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('created_by')
                    ->default(fn () => auth()->id())
                    ->dehydrated(),

                Section::make('Registo de Consumo')
                    ->columns(2)
                    ->schema([
                        Select::make('flock_id')
                            ->label('Lote (Opcional)')
                            ->relationship('flock', 'name')
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        DatePicker::make('consumption_date')
                            ->label('Data do Consumo')
                            ->default(today())
                            ->native(false)
                            ->required(),

                        TextInput::make('quantity_consumed')
                            ->label('Quantidade Consumida')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->maxValue(fn (?EggConsumption $record): int => self::maxAvailable($record))
                            ->helperText(fn (?EggConsumption $record): string => 'Disponível em stock: ' . number_format(self::maxAvailable($record), 0, ',', ' ') . ' ovos')
                            ->validationMessages([
                                'max' => 'A quantidade não pode ser superior ao stock disponível (:max ovos).',
                            ])
                            ->required(),

                        Select::make('purpose')
                            ->label('Finalidade')
                            ->options([
                                'internal' => 'Consumo Interno',
                                'staff' => 'Equipa / Funcionários',
                                'donation' => 'Doação',
                                'sample' => 'Amostra / Teste',
                                'other' => 'Outro',
                            ])
                            ->default('internal')
                            ->native(false)
                            ->required(),
                    ]),

                Section::make('Observações')
                    ->schema([
                        Textarea::make('notes')
                            ->label('Notas')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
