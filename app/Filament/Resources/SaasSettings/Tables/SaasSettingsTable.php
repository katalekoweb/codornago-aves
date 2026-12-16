<?php

namespace App\Filament\Resources\SaasSettings\Tables;

use App\Filament\Resources\SaasSettings\SaasSettingResource;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SaasSettingsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('site_name')
                    ->label('Plataforma')
                    ->weight('bold'),

                TextColumn::make('email')
                    ->label('E-mail')
                    ->placeholder('—'),

                TextColumn::make('whatsapp')
                    ->label('WhatsApp')
                    ->placeholder('—'),

                TextColumn::make('meta_title')
                    ->label('Meta Title')
                    ->limit(40)
                    ->placeholder('—'),

                IconColumn::make('maintenance_mode')
                    ->label('Manutenção')
                    ->boolean(),

                TextColumn::make('updated_at')
                    ->label('Atualizado em')
                    ->dateTime('d/m/Y H:i'),
            ])
            ->recordActions([
                ViewAction::make()
                    ->visible(fn (Model $record): bool => SaasSettingResource::canView($record)),
                EditAction::make()
                    ->visible(fn (Model $record): bool => SaasSettingResource::canEdit($record)),
            ])
            ->toolbarActions([]);
    }
}
