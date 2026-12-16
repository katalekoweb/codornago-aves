<?php

namespace App\Filament\Resources\VaccinationSchedules\Schemas;

use App\Models\Flock;
use App\Models\Vaccine;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class VaccinationScheduleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Alvo da vacinação')
                    ->description('Selecione o lote de aves e a vacina a aplicar.')
                    ->icon(Heroicon::OutlinedBeaker)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('flock_id')
                                    ->label('Lote')
                                    ->relationship('flock', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function (?string $state, Set $set, Get $get): void {
                                        if (! $state || filled($get('planned_quantity'))) {
                                            return;
                                        }

                                        $flock = Flock::query()->find($state);
                                        $quantity = $flock?->current_quantity ?? $flock?->quantity ?? null;

                                        if ($quantity) {
                                            $set('planned_quantity', $quantity);
                                        }
                                    })
                                    ->required(),

                                Select::make('vaccine_id')
                                    ->label('Vacina')
                                    ->relationship(
                                        name: 'vaccine',
                                        titleAttribute: 'name',
                                        modifyQueryUsing: fn (Builder $query, ?string $state): Builder => $query
                                            ->where(function (Builder $q) use ($state): void {
                                                $q->where('is_active', true);

                                                if ($state) {
                                                    $q->orWhere($q->qualifyColumn('id'), $state);
                                                }
                                            })
                                            ->orderBy('name'),
                                    )
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function (?string $state, Set $set, Get $get): void {
                                        if (! $state || filled($get('planned_dosage'))) {
                                            return;
                                        }

                                        $vaccine = Vaccine::query()->find($state);

                                        if (filled($vaccine?->recommended_dosage)) {
                                            $set('planned_dosage', $vaccine->recommended_dosage);
                                        }
                                    })
                                    ->required(),
                            ]),
                    ]),

                Section::make('Planeamento e aplicação')
                    ->description('Defina a data, estado, quantidade prevista e observações.')
                    ->icon(Heroicon::OutlinedCalendar)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                DatePicker::make('scheduled_date')
                                    ->label('Data agendada')
                                    ->native(false)
                                    ->displayFormat('d/m/Y')
                                    ->default(now()->addDay())
                                    ->required(),

                                Select::make('status')
                                    ->label('Estado')
                                    ->options([
                                        'pending' => 'Pendente',
                                        'in_progress' => 'Em curso',
                                        'completed' => 'Concluída',
                                        'cancelled' => 'Cancelada',
                                    ])
                                    ->default('pending')
                                    ->native(false)
                                    ->required(),

                                TextInput::make('planned_quantity')
                                    ->label('Quantidade prevista')
                                    ->numeric()
                                    ->minValue(1)
                                    ->suffix('aves')
                                    ->required(),

                                TextInput::make('planned_dosage')
                                    ->label('Dosagem prevista')
                                    ->placeholder('Ex.: 1 gota/ave ou 0,5 ml')
                                    ->maxLength(255),
                            ]),

                        Textarea::make('notes')
                            ->label('Notas e instruções')
                            ->placeholder('Via de aplicação, cuidados prévios ou observações do lote...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Hidden::make('created_by')
                    ->default(fn () => auth()->id())
                    ->dehydrated(true),
            ]);
    }
}
