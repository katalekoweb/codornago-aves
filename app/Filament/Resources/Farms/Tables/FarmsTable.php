<?php

namespace App\Filament\Resources\Farms\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use App\Models\Farm;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;

class FarmsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->defaultSort('name', 'asc')
            ->columns([
                TextColumn::make('name')
                    ->label('Granja')
                    ->searchable()
                    ->sortable()
                    ->weight('bold'),

                TextColumn::make('type')
                    ->label('Tipo')
                    ->badge()
                    ->color('gray')
                    ->formatStateUsing(fn(?string $state): string => match ($state) {
                        'individual' => 'Individual',
                        'organization' => 'Organização',
                        default => $state ?? '—',
                    })
                    ->sortable(),

                TextColumn::make('country.name')
                    ->label('País')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('owner.name')
                    ->label('Proprietário')
                    ->placeholder('Não definido')
                    ->searchable()
                    ->sortable()
                    ->toggleable(),

                TextColumn::make('phone')
                    ->label('Telefone')
                    ->placeholder('—')
                    ->searchable()
                    ->toggleable(),

                TextColumn::make('email')
                    ->label('Email')
                    ->placeholder('—')
                    ->searchable()
                    ->copyable()
                    ->copyMessage('Email copiado')
                    ->copyMessageDuration(1500)
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('tax_number')
                    ->label('NIF')
                    ->placeholder('—')
                    ->searchable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('status')
                    ->label('Estado')
                    ->badge()
                    ->color(fn(?string $state): string => match ($state) {
                        'active' => 'success',
                        'inactive' => 'gray',
                        'suspended' => 'danger',
                        default => 'info',
                    })
                    ->formatStateUsing(fn(?string $state): string => match ($state) {
                        'active' => 'Ativa',
                        'inactive' => 'Inativa',
                        'suspended' => 'Suspensa',
                        default => $state ?? '—',
                    })
                    ->sortable(),

                TextColumn::make('created_at')
                    ->label('Criada em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Atualizada em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
                    ->label('Eliminada em')
                    ->dateTime('d/m/Y H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Estado')
                    ->options([
                        'active' => 'Ativa',
                        'inactive' => 'Inativa',
                        'suspended' => 'Suspensa',
                    ]),

                SelectFilter::make('type')
                    ->label('Tipo')
                    ->options([
                        'individual' => 'Individual',
                        'organization' => 'Organização',
                    ]),

                SelectFilter::make('country_id')
                    ->label('País')
                    ->relationship('country', 'name')
                    ->searchable()
                    ->preload(),

                TrashedFilter::make()
                    ->label('Registos Eliminados'),
            ])
            ->recordActions([

                Action::make('useFarm')
                    ->label('Usar exploração')
                    ->icon(Heroicon::OutlinedArrowRightOnRectangle)
                    ->color('success')
                    ->visible(fn(Farm $record): bool => (auth()->user()?->hasRole('admin') ?? false)
                        && (int) auth()->user()?->farm_id !== (int) $record->id)
                    ->requiresConfirmation()
                    ->modalHeading('Entrar na exploração')
                    ->modalDescription(fn(Farm $record): string => "Desejas trabalhar agora no contexto da exploração \"{$record->name}\"?")
                    ->modalSubmitActionLabel('Usar exploração')
                    ->action(function (Farm $record): void {
                        $user = auth()->user();
                        $user->farm_id = $record->id;
                        $user->save();

                        Notification::make()
                            ->title('Exploração ativa alterada')
                            ->body("Estás agora a trabalhar na exploração: {$record->name}.")
                            ->success()
                            ->send();
                    }),

                Action::make('leaveFarm')
                    ->label('Sair da exploração')
                    ->icon(Heroicon::OutlinedArrowLeftOnRectangle)
                    ->color('warning')
                    ->visible(fn(Farm $record): bool => (auth()->user()?->hasRole('admin') ?? false)
                        && (int) auth()->user()?->farm_id === (int) $record->id)
                    ->action(function (): void {
                        $user = auth()->user();
                        $user->farm_id = null;
                        $user->save();

                        Notification::make()
                            ->title('Contexto global restaurado')
                            ->body('Saíste do contexto da exploração.')
                            ->info()
                            ->send();
                    }),

                ViewAction::make()->label('Ver'),
                EditAction::make()->label('Editar'),
                DeleteAction::make()->label('Eliminar'),
                RestoreAction::make()->label('Restaurar'),
                ForceDeleteAction::make()->label('Eliminar permanentemente'),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make()->label('Eliminar selecionadas'),
                    RestoreBulkAction::make()->label('Restaurar selecionadas'),
                    ForceDeleteBulkAction::make()->label('Eliminar permanentemente'),
                ]),
            ]);
    }
}
