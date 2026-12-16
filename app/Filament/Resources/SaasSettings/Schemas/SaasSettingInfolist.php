<?php

namespace App\Filament\Resources\SaasSettings\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SaasSettingInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Identidade e Contactos')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('site_name')
                            ->label('Nome da Plataforma')
                            ->weight('bold'),

                        TextEntry::make('email')
                            ->label('E-mail')
                            ->placeholder('—'),

                        TextEntry::make('phone')
                            ->label('Telefone')
                            ->placeholder('—'),

                        TextEntry::make('whatsapp')
                            ->label('WhatsApp')
                            ->placeholder('—'),

                        TextEntry::make('city')
                            ->label('Cidade')
                            ->placeholder('—'),

                        TextEntry::make('country')
                            ->label('País')
                            ->placeholder('—'),

                        ImageEntry::make('logo_path')
                            ->label('Logótipo')
                            ->columnSpanFull(),
                    ]),

                Section::make('SEO e Estado do Sistema')
                    ->columns(3)
                    ->schema([
                        TextEntry::make('meta_title')
                            ->label('Meta Title')
                            ->placeholder('—'),

                        IconEntry::make('allow_registrations')
                            ->label('Permite Registos')
                            ->boolean(),

                        IconEntry::make('maintenance_mode')
                            ->label('Em Manutenção')
                            ->boolean(),

                        TextEntry::make('meta_description')
                            ->label('Meta Description')
                            ->placeholder('—')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
