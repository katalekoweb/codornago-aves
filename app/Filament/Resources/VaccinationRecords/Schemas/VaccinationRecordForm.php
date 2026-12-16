<?php

namespace App\Filament\Resources\VaccinationRecords\Schemas;

use App\Models\Flock;
use App\Models\VaccinationSchedule;
use App\Models\Vaccine;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;

class VaccinationRecordForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Lote, vacina e agendamento')
                    ->description('Associe opcionalmente a uma agenda prevista ou selecione o lote e a vacina aplicada.')
                    ->icon(Heroicon::OutlinedBeaker)
                    ->schema([
                        Select::make('vaccination_schedule_id')
                            ->label('Agenda de vacinação (opcional)')
                            ->relationship(
                                name: 'vaccinationSchedule',
                                titleAttribute: 'id',
                                modifyQueryUsing: fn (Builder $query, ?string $state): Builder => $query
                                    ->with(['flock', 'vaccine'])
                                    ->where(function (Builder $q) use ($state): void {
                                        $q->whereIn('status', ['pending', 'in_progress']);

                                        if ($state) {
                                            $q->orWhere($q->qualifyColumn('id'), $state);
                                        }
                                    })
                                    ->orderBy('scheduled_date'),
                            )
                            ->getOptionLabelFromRecordUsing(
                                fn (VaccinationSchedule $record): string => sprintf(
                                    '%s — %s (%s)',
                                    $record->flock?->name ?? 'Lote',
                                    $record->vaccine?->name ?? 'Vacina',
                                    $record->scheduled_date?->format('d/m/Y') ?? 'Sem data',
                                )
                            )
                            ->searchable()
                            ->preload()
                            ->live()
                            ->afterStateUpdated(function (?string $state, Set $set, Get $get): void {
                                if (! $state) {
                                    return;
                                }

                                $schedule = VaccinationSchedule::query()->find($state);

                                if (! $schedule) {
                                    return;
                                }

                                if (blank($get('flock_id'))) {
                                    $set('flock_id', $schedule->flock_id);
                                }

                                if (blank($get('vaccine_id'))) {
                                    $set('vaccine_id', $schedule->vaccine_id);
                                }

                                if (blank($get('quantity_vaccinated'))) {
                                    $set('quantity_vaccinated', $schedule->planned_quantity);
                                }

                                if (blank($get('dosage')) && filled($schedule->planned_dosage)) {
                                    $set('dosage', $schedule->planned_dosage);
                                }
                            })
                            ->placeholder('Sem agendamento associado')
                            ->nullable()
                            ->columnSpanFull(),

                        Grid::make(2)
                            ->schema([
                                Select::make('flock_id')
                                    ->label('Lote')
                                    ->relationship('flock', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->live()
                                    ->afterStateUpdated(function (?string $state, Set $set, Get $get): void {
                                        if (! $state || filled($get('quantity_vaccinated'))) {
                                            return;
                                        }

                                        $flock = Flock::query()->find($state);
                                        $quantity = $flock?->current_quantity ?? $flock?->quantity ?? null;

                                        if ($quantity) {
                                            $set('quantity_vaccinated', $quantity);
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
                                        if (! $state || filled($get('dosage'))) {
                                            return;
                                        }

                                        $vaccine = Vaccine::query()->find($state);

                                        if (filled($vaccine?->recommended_dosage)) {
                                            $set('dosage', $vaccine->recommended_dosage);
                                        }
                                    })
                                    ->required(),
                            ]),
                    ]),

                Section::make('Detalhes da aplicação')
                    ->description('Registe quando foi aplicada, quantidade de aves, dosagem e próximo reforço.')
                    ->icon(Heroicon::OutlinedClipboardDocumentCheck)
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                DateTimePicker::make('administered_at')
                                    ->label('Data e hora da aplicação')
                                    ->seconds(false)
                                    ->native(false)
                                    ->displayFormat('d/m/Y H:i')
                                    ->default(now())
                                    ->required(),

                                TextInput::make('administered_by')
                                    ->label('Aplicada por')
                                    ->placeholder('Nome do técnico ou responsável')
                                    ->default(fn () => auth()->user()?->name)
                                    ->maxLength(255),

                                TextInput::make('quantity_vaccinated')
                                    ->label('Quantidade vacinada')
                                    ->numeric()
                                    ->minValue(1)
                                    ->suffix('aves')
                                    ->required(),

                                TextInput::make('dosage')
                                    ->label('Dosagem aplicada')
                                    ->placeholder('Ex.: 1 gota/ave ou 0,5 ml')
                                    ->maxLength(255),

                                DatePicker::make('next_vaccination_date')
                                    ->label('Próxima vacinação / reforço')
                                    ->native(false)
                                    ->displayFormat('d/m/Y')
                                    ->after('administered_at')
                                    ->nullable(),
                            ]),

                        Textarea::make('notes')
                            ->label('Observações')
                            ->placeholder('Lote do frasco, reações observadas ou notas técnicas...')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),

                Hidden::make('created_by')
                    ->default(fn () => auth()->id())
                    ->dehydrated(true),
            ]);
    }
}
