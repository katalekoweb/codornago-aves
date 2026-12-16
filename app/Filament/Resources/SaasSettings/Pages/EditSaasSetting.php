<?php

namespace App\Filament\Resources\SaasSettings\Pages;

use App\Filament\Resources\SaasSettings\SaasSettingResource;
use App\Http\Controllers\PublicSiteController;
use App\Models\SaasSetting;
use Filament\Actions\Action;
use Filament\Forms\Components\Radio;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Throwable;

class EditSaasSetting extends EditRecord
{
    protected static string $resource = SaasSettingResource::class;

    protected function getHeaderActions(): array
    {
        $isAdmin = fn (): bool => auth()->user()?->hasRole('admin') ?? false;

        return [
            Action::make('generateSitemap')
                ->label('Gerar Sitemap')
                ->icon(Heroicon::OutlinedGlobeAlt)
                ->color('info')
                ->visible($isAdmin)
                ->action(function (): void {
                    try {
                        app(PublicSiteController::class)->generateSitemapFile();

                        Notification::make()
                            ->title('Sitemap gerado com sucesso')
                            ->body('O ficheiro public/sitemap.xml foi atualizado.')
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Erro ao gerar sitemap')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('clearCache')
                ->label('Limpar Cache')
                ->icon(Heroicon::OutlinedArrowPath)
                ->color('gray')
                ->visible($isAdmin)
                ->requiresConfirmation()
                ->modalHeading('Limpar cache do sistema')
                ->modalDescription('Isto irá limpar caches de aplicação, configuração, rotas, views e configurações do SaaS.')
                ->action(function (): void {
                    try {
                        Cache::forget(SaasSetting::CACHE_KEY);
                        Artisan::call('cache:clear');
                        Artisan::call('optimize:clear');

                        Notification::make()
                            ->title('Cache limpa com sucesso')
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Erro ao limpar cache')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('runBackup')
                ->label('Rodar Backup')
                ->icon(Heroicon::OutlinedServerStack)
                ->color('success')
                ->visible($isAdmin)
                ->requiresConfirmation()
                ->modalHeading('Executar backup com Spatie')
                ->modalDescription('Selecione o tipo de backup a executar.')
                ->schema([
                    Radio::make('backup_scope')
                        ->label('Escopo do Backup')
                        ->options([
                            'full' => 'Completo (Base de dados + Ficheiros)',
                            'db_only' => 'Apenas Base de Dados (--only-db)',
                        ])
                        ->default('full')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    try {
                        $params = ($data['backup_scope'] ?? 'full') === 'db_only'
                            ? ['--only-db' => true]
                            : [];

                        Artisan::call('backup:run', $params);

                        Notification::make()
                            ->title('Backup concluído com sucesso')
                            ->body(trim(Artisan::output()) ?: 'Backup gerado pelo Spatie.')
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Falha ao executar backup')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),

            Action::make('runMigrations')
                ->label('Migrations')
                ->icon(Heroicon::OutlinedCircleStack)
                ->color('danger')
                ->visible($isAdmin)
                ->requiresConfirmation()
                ->modalHeading('Executar Migrations na Base de Dados')
                ->modalDescription('ATENÇÃO: "Migrate Fresh + Seed" apaga todas as tabelas e recria os dados iniciais.')
                ->schema([
                    Radio::make('mode')
                        ->label('Modo de Execução')
                        ->options([
                            'migrate' => 'Apenas rodar novas migrations (php artisan migrate --force)',
                            'fresh_seed' => 'Migrate Fresh + Seed (apaga tudo e recria com seed)',
                        ])
                        ->default('migrate')
                        ->required(),
                ])
                ->action(function (array $data): void {
                    try {
                        if (($data['mode'] ?? 'migrate') === 'fresh_seed') {
                            Artisan::call('migrate:fresh', [
                                '--seed' => true,
                                '--force' => true,
                            ]);
                            Cache::forget(SaasSetting::CACHE_KEY);

                            Notification::make()
                                ->title('Migrate Fresh + Seed concluído')
                                ->body('A base de dados foi recriada e os seeders foram executados.')
                                ->success()
                                ->send();

                            return;
                        }

                        Artisan::call('migrate', ['--force' => true]);

                        Notification::make()
                            ->title('Migrations executadas com sucesso')
                            ->body(trim(Artisan::output()) ?: 'Base de dados atualizada.')
                            ->success()
                            ->send();
                    } catch (Throwable $e) {
                        Notification::make()
                            ->title('Erro ao executar migrations')
                            ->body($e->getMessage())
                            ->danger()
                            ->send();
                    }
                }),
        ];
    }

    protected function getSavedNotificationTitle(): ?string
    {
        return 'Configurações do SaaS guardadas com sucesso';
    }
}
