<?php

namespace App\Filament\Resources\EggIncubations\Tables;

use App\Filament\Resources\EggIncubations\EggIncubationResource;
use App\Models\EggIncubation;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class EggIncubationsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('batch_code')
                    ->label('Código')
                    ->placeholder('—')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('incubation_start_date')
                    ->label('Início')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('expected_hatch_date')
                    ->label('Eclosão Prevista')
                    ->date('d/m/Y')
                    ->sortable(),

                TextColumn::make('sourceFlock.name')
                    ->label('Origem')
                    ->placeholder('—')
                    ->searchable(),

                TextColumn::make('hatchedFlock.name')
                    ->label('Lote Gerado')
                    ->placeholder('—')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('eggs_incubated')
                    ->label('Incubados')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('chicks_hatched')
                    ->label('Nascidos')
                    ->numeric()
                    ->sortable(),

                TextColumn::make('hatch_rate')
                    ->label('Taxa')
                    ->getStateUsing(fn (EggIncubation $record): string => number_format($record->hatch_rate, 1, ',', ' ') . '%')
                    ->badge()
                    ->color('info'),

                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'hatched' => 'Eclodido',
                        'cancelled' => 'Cancelado',
                        default => 'Em Incubação',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'hatched' => 'success',
                        'cancelled' => 'danger',
                        default => 'warning',
                    })
                    ->sortable(),
            ])
            ->defaultSort('incubation_start_date', 'desc')
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        'incubating' => 'Em Incubação',
                        'hatched' => 'Eclodido',
                        'cancelled' => 'Cancelado',
                    ]),

                SelectFilter::make('source_flock_id')
                    ->label('Lote de Origem')
                    ->relationship('sourceFlock', 'name')
                    ->searchable()
                    ->preload(),
            ])
            ->recordActions([
                Action::make('registerHatch')
                    ->label('Registar Eclosão')
                    ->icon(Heroicon::OutlinedSparkles)
                    ->color('success')
                    ->visible(fn (EggIncubation $record): bool => EggIncubationResource::canEdit($record)
                        && $record->status !== 'hatched')
                    ->fillForm(fn (EggIncubation $record): array => [
                        'actual_hatch_date' => ($record->actual_hatch_date ?? $record->expected_hatch_date ?? today())->toDateString(),
                        'chicks_hatched' => max(0, (int) $record->eggs_incubated),
                        'unhatched_eggs' => (int) ($record->unhatched_eggs ?? 0),
                        'dead_chicks' => (int) ($record->dead_chicks ?? 0),
                        'flock_name' => 'Lote ' . ($record->batch_code ?: ('INC-' . $record->id)),
                    ])
                    ->schema([
                        DatePicker::make('actual_hatch_date')
                            ->label('Data da Eclosão')
                            ->native(false)
                            ->required(),

                        TextInput::make('flock_name')
                            ->label('Nome do Novo Lote')
                            ->maxLength(120)
                            ->required(),

                        Select::make('bird_type_id')
                            ->label('Tipo de Ave')
                            ->relationship('sourceFlock.birdType', 'name') // ajusta se o model Flock tiver relação direta 'birdType'
                            ->searchable()
                            ->preload()
                            ->nullable(),

                        TextInput::make('chicks_hatched')
                            ->label('Pintos Nascidos (Viáveis)')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->required(),

                        TextInput::make('unhatched_eggs')
                            ->label('Ovos Não Eclodidos / Gorados')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required(),

                        TextInput::make('dead_chicks')
                            ->label('Pintos Mortos na Eclosão')
                            ->numeric()
                            ->integer()
                            ->minValue(0)
                            ->default(0)
                            ->required()
                            ->rule(function (Get $get, EggIncubation $record): \Closure {
                                return function (string $attribute, mixed $value, \Closure $fail) use ($get, $record): void {
                                    $chicks = (int) ($get('chicks_hatched') ?? 0);
                                    $unhatched = (int) ($get('unhatched_eggs') ?? 0);
                                    $dead = (int) ($value ?? 0);

                                    if ($chicks + $unhatched + $dead > (int) $record->eggs_incubated) {
                                        $fail('A soma de pintos nascidos, não eclodidos e mortos não pode exceder os ovos incubados (' . $record->eggs_incubated . ').');
                                    }
                                };
                            }),
                    ])
                    ->action(function (EggIncubation $record, array $data): void {
                        $flock = $record->hatchAndCreateFlock($data);

                        Notification::make()
                            ->title('Eclosão registada e lote criado')
                            ->body("Lote \"{$flock->name}\" criado com {$flock->initial_quantity} pintos.")
                            ->success()
                            ->send();
                    }),

                ViewAction::make()
                    ->visible(fn (Model $record): bool => EggIncubationResource::canView($record)),
                EditAction::make()
                    ->visible(fn (Model $record): bool => EggIncubationResource::canEdit($record)),
                DeleteAction::make()
                    ->visible(fn (Model $record): bool => EggIncubationResource::canDelete($record)),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()
                        ->visible(fn (): bool => EggIncubationResource::canDeleteAny()),
                ]),
            ]);
    }
}
