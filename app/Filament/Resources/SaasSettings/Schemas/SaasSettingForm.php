<?php

namespace App\Filament\Resources\SaasSettings\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Hidden;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Schema;

class SaasSettingForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Hidden::make('updated_by')
                    ->default(fn () => auth()->id())
                    ->dehydrated(),

                Tabs::make('Configurações')
                    ->columnSpanFull()
                    ->tabs([
                        Tab::make('Identidade')
                            ->schema([
                                Section::make('Marca e Logos')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('site_name')
                                            ->label('Nome da Plataforma')
                                            ->required()
                                            ->maxLength(120),

                                        TextInput::make('tagline')
                                            ->label('Slogan / Tagline')
                                            ->maxLength(255),

                                        FileUpload::make('logo_path')
                                            ->label('Logótipo')
                                            ->image()
                                            ->directory('saas/branding')
                                            ->nullable(),

                                        FileUpload::make('favicon_path')
                                            ->label('Favicon')
                                            ->image()
                                            ->directory('saas/branding')
                                            ->nullable(),
                                    ]),
                            ]),

                        Tab::make('Contactos e Redes')
                            ->schema([
                                Section::make('Atendimento e Localização')
                                    ->columns(3)
                                    ->schema([
                                        TextInput::make('email')
                                            ->label('E-mail Principal')
                                            ->email()
                                            ->maxLength(150),

                                        TextInput::make('support_email')
                                            ->label('E-mail de Suporte')
                                            ->email()
                                            ->maxLength(150),

                                        TextInput::make('phone')
                                            ->label('Telefone')
                                            ->tel()
                                            ->maxLength(40),

                                        TextInput::make('whatsapp')
                                            ->label('WhatsApp')
                                            ->tel()
                                            ->placeholder('Ex.: +244 923 000 000')
                                            ->maxLength(40),

                                        TextInput::make('business_hours')
                                            ->label('Horário de Atendimento')
                                            ->placeholder('Seg–Sex, 08:00–17:00')
                                            ->maxLength(150),

                                        TextInput::make('country')
                                            ->label('País')
                                            ->maxLength(100),

                                        TextInput::make('city')
                                            ->label('Cidade')
                                            ->maxLength(100),

                                        TextInput::make('address')
                                            ->label('Endereço')
                                            ->columnSpan(2)
                                            ->maxLength(255),

                                        Textarea::make('whatsapp_default_message')
                                            ->label('Mensagem Padrão do WhatsApp')
                                            ->rows(2)
                                            ->columnSpanFull(),
                                    ]),

                                Section::make('Redes Sociais')
                                    ->columns(3)
                                    ->schema([
                                        TextInput::make('instagram_url')
                                            ->label('Instagram')
                                            ->url()
                                            ->maxLength(255),

                                        TextInput::make('facebook_url')
                                            ->label('Facebook')
                                            ->url()
                                            ->maxLength(255),

                                        TextInput::make('linkedin_url')
                                            ->label('LinkedIn')
                                            ->url()
                                            ->maxLength(255),

                                        TextInput::make('youtube_url')
                                            ->label('YouTube')
                                            ->url()
                                            ->maxLength(255),

                                        TextInput::make('tiktok_url')
                                            ->label('TikTok')
                                            ->url()
                                            ->maxLength(255),
                                    ]),
                            ]),

                        Tab::make('Landing Page')
                            ->schema([
                                Section::make('Secção Principal (Hero)')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('hero_badge')
                                            ->label('Badge / Destaque Superior')
                                            ->maxLength(120),

                                        TextInput::make('hero_title')
                                            ->label('Título Principal')
                                            ->maxLength(255),

                                        Textarea::make('hero_subtitle')
                                            ->label('Subtítulo')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        TextInput::make('hero_cta_text')
                                            ->label('Texto do Botão Principal (CTA)')
                                            ->maxLength(80),

                                        TextInput::make('hero_cta_url')
                                            ->label('Link do Botão Principal (CTA)')
                                            ->maxLength(255),

                                        TextInput::make('demo_video_url')
                                            ->label('URL do Vídeo de Demonstração')
                                            ->url()
                                            ->maxLength(255),

                                        FileUpload::make('hero_image_path')
                                            ->label('Imagem da Landing Page')
                                            ->image()
                                            ->directory('saas/landing')
                                            ->nullable(),

                                        Textarea::make('footer_about')
                                            ->label('Texto Sobre no Rodapé')
                                            ->rows(3)
                                            ->columnSpanFull(),
                                    ]),
                            ]),

                        Tab::make('SEO e Analytics')
                            ->schema([
                                Section::make('Meta Tags e Rastreamento')
                                    ->columns(2)
                                    ->schema([
                                        TextInput::make('meta_title')
                                            ->label('Meta Title')
                                            ->maxLength(160),

                                        TextInput::make('meta_keywords')
                                            ->label('Meta Keywords')
                                            ->placeholder('avicultura, ovos, gestão de lotes')
                                            ->maxLength(255),

                                        Textarea::make('meta_description')
                                            ->label('Meta Description')
                                            ->rows(3)
                                            ->columnSpanFull(),

                                        FileUpload::make('og_image_path')
                                            ->label('Imagem de Partilha (Open Graph)')
                                            ->image()
                                            ->directory('saas/seo')
                                            ->nullable(),

                                        TextInput::make('google_analytics_id')
                                            ->label('Google Analytics ID')
                                            ->placeholder('G-XXXXXXXXXX')
                                            ->maxLength(60),

                                        TextInput::make('facebook_pixel_id')
                                            ->label('Facebook Pixel ID')
                                            ->maxLength(60),
                                    ]),
                            ]),

                        Tab::make('Sistema e Legal')
                            ->schema([
                                Section::make('Acesso e Links Legais')
                                    ->columns(2)
                                    ->schema([
                                        Toggle::make('allow_registrations')
                                            ->label('Permitir Novos Registos')
                                            ->default(true),

                                        Toggle::make('maintenance_mode')
                                            ->label('Modo de Manutenção')
                                            ->default(false),

                                        TextInput::make('terms_url')
                                            ->label('URL dos Termos de Uso')
                                            ->maxLength(255),

                                        TextInput::make('privacy_url')
                                            ->label('URL da Política de Privacidade')
                                            ->maxLength(255),
                                    ]),
                            ]),
                    ]),
            ]);
    }
}
