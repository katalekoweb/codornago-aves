<?php

namespace App\Filament\Resources\FlockMovements\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class FlockMovementForm
{
    public static function configure(Schema $schema): Schema
    {
        $user = auth()->user();
        $isAdmin = $user?->hasRole('admin') ?? false;
        $activeFarmId = $user?->farm_id;
        $showFarmSelect = $isAdmin && empty($activeFarmId);

        return $schema
            ->components([
                Section::make('Dados do Movimento')
                    ->description('Regista entradas, saídas, transferências, quebras ou mortalidade do lote.')
                    ->icon(Heroicon::OutlinedArrowsRightLeft)
                    ->columns(2)
                    ->schema([
                        Select::make('farm_id')
                            ->label('Granja / Exploração')
                            ->relationship(name: 'farm', titleAttribute: 'name')
                            ->searchable()
                            ->preload()
                            ->required($showFarmSelect)
                            ->visible($showFarmSelect)
                            ->dehydrated($showFarmSelect),

                        Select::make('flock_id')
                            ->label('Lote')
                            ->relationship(
                                name: 'flock',
                                titleAttribute: 'name',
                                modifyQueryUsing: function (Builder $query) use ($activeFarmId): Builder {
                                    if ($activeFarmId) {
                                        $query->where('farm_id', $activeFarmId);
                                    }

                                    return $query->orderBy('name');
                                },
                            )
                            ->searchable()
                            ->preload()
                            ->required(),

                        Select::make('movement_type')
                            ->label('Tipo de Movimento')
                            ->options([
                                'entry' => 'Entrada',
                                'transfer' => 'Transferência',
                                'mortality' => 'Mortalidade',
                                'culled' => 'Refugo / Descarte',
                                'sale' => 'Saída / Venda',
                                'adjustment' => 'Ajuste',
                            ])
                            ->required()
                            ->native(false),

                        TextInput::make('quantity')
                            ->label('Quantidade de Aves')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->rule(function ($get, ?\App\Models\FlockMovement $record) {
                                return function (string $attribute, mixed $value, \Closure $fail) use ($get, $record): void {
                                    $type = $get('movement_type');
                                    $flockId = $get('flock_id');

                                    if (! in_array($type, ['mortality', 'culled', 'sale'], true) || ! $flockId) {
                                        return;
                                    }

                                    $flock = \App\Models\Flock::query()->withoutGlobalScopes()->find($flockId);

                                    if (! $flock) {
                                        return;
                                    }

                                    $available = (int) $flock->current_quantity;

                                    // Se estiver a editar um movimento de saída do mesmo lote, devolve a quantidade anterior ao cálculo
                                    if ($record && (int) $record->flock_id === (int) $flockId) {
                                        $oldType = (string) $record->getOriginal('movement_type');
                                        if (in_array($oldType, ['mortality', 'culled', 'sale'], true)) {
                                            $available += abs((int) $record->getOriginal('quantity'));
                                        }
                                    }

                                    if ((int) $value > $available) {
                                        $fail("A quantidade ({$value}) excede o efetivo disponível no lote ({$available}).");
                                    }
                                };
                            })
                            ->required(),

                        DateTimePicker::make('movement_at')
                            ->label('Data e Hora do Movimento')
                            ->default(now())
                            ->displayFormat('d/m/Y H:i')
                            ->native(false)
                            ->required(),

                        TextInput::make('reason')
                            ->label('Motivo')
                            ->placeholder('Ex: Transferência de pavilhão, baixa térmica, venda parcial...')
                            ->maxLength(255),

                        Textarea::make('notes')
                            ->label('Observações')
                            ->placeholder('Detalhes adicionais sobre o movimento...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
