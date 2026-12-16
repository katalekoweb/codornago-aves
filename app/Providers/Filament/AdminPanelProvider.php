<?php

namespace App\Providers\Filament;

use App\Filament\Widgets\BirdsByTypeChart;
use App\Filament\Widgets\BirdsByTypeStatsOverview;
use App\Filament\Widgets\BirdStatsOverview;
use App\Filament\Widgets\DailyFeedConsumptionChartWidget;
use App\Filament\Widgets\FeedingOverviewStatsWidget;
use App\Filament\Widgets\TotalBirdsLast12MonthsChart;
use App\Models\User;
use Asignua\FilamentChat\FilamentChatPlugin;
use Filament\Http\Middleware\Authenticate;
use Filament\Http\Middleware\AuthenticateSession;
use Filament\Http\Middleware\DisableBladeIconComponents;
use Filament\Http\Middleware\DispatchServingFilamentEvent;
use Filament\Pages\Dashboard;
use Filament\Panel;
use Filament\PanelProvider;
use Filament\Support\Colors\Color;
use Filament\Widgets\AccountWidget;
use Filament\Widgets\FilamentInfoWidget;
use Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse;
use Illuminate\Cookie\Middleware\EncryptCookies;
use Illuminate\Foundation\Http\Middleware\PreventRequestForgery;
use Illuminate\Routing\Middleware\SubstituteBindings;
use Illuminate\Session\Middleware\StartSession;
use Illuminate\View\Middleware\ShareErrorsFromSession;
use Khwr\FilamentQt5Theme\FilamentQt5ThemePlugin;
use Filament\Navigation\NavigationGroup;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Contracts\View\View;

class AdminPanelProvider extends PanelProvider
{
    public function panel(Panel $panel): Panel
    {
        return $panel
            ->default()
            ->id('admin')
            ->path('admin')
            ->viteTheme('resources/css/filament/admin/theme.css')
            ->login()
            ->passwordReset()
            ->brandName(config('app.name'))
            ->brandLogo(fn(): View => view('filament.brand'))
            ->brandLogoHeight('auto')
            ->colors([
                'primary' => Color::Orange,
                'gray' => Color::Stone,
                'success' => Color::Green,
                'warning' => Color::Yellow,
                'danger' => Color::Red,
                'info' => Color::Blue,
            ])
            ->discoverResources(in: app_path('Filament/Resources'), for: 'App\Filament\Resources')
            ->discoverPages(in: app_path('Filament/Pages'), for: 'App\Filament\Pages')
            ->pages([
                Dashboard::class,
            ])
            // ->discoverWidgets(in: app_path('Filament/Widgets'), for: 'App\Filament\Widgets')
            ->widgets([
                // AccountWidget::class,
                // FilamentInfoWidget::class,
                BirdStatsOverview::class,
                BirdsByTypeStatsOverview::class,
                BirdsByTypeChart::class,
                TotalBirdsLast12MonthsChart::class,
                FeedingOverviewStatsWidget::class,
                DailyFeedConsumptionChartWidget::class,
                \App\Filament\Widgets\EggsOverviewWidget::class,
                \App\Filament\Widgets\EggsMonthlyEvolutionChart::class,
            ])
            ->middleware([
                DisableBladeIconComponents::class,
                EncryptCookies::class,
                AddQueuedCookiesToResponse::class,
                StartSession::class,
                ShareErrorsFromSession::class,
                PreventRequestForgery::class,
                AuthenticateSession::class,
                SubstituteBindings::class,
                DispatchServingFilamentEvent::class,
            ])
            ->authMiddleware([
                Authenticate::class,
            ])
            ->plugin(FilamentQt5ThemePlugin::make()->semanticColors(success: '#2E7D32', error: '#C62828', warning: '#B36A00')
                ->neutralColor('#6B7280') // regenerates the neutral gray scale (warm vs. cool gray)
                ->surface([
                    'window' => '#E8EAEC',
                    'widget' => '#F0F2F4',
                    'toolbarBackground' => 'linear-gradient(to bottom, #EDEEF0 0%, #D8DADD 100%)',
                    'toolbarBorder' => '#ABADB0',
                    'menubar' => '#E4E6E9',
                    'tableHeader' => 'linear-gradient(to bottom, #E8EAED 0%, #D4D6DA 100%)',
                    'tab' => '#D4D7DB',
                    'tabActive' => '#F0F2F4',
                    'tabBorder' => '#ABADB0',
                    'rowAlt' => '#EEF0F2',
                    'rowSelected' => '#D6E4EF',
                    'rowSelectedText' => '#1C1F23',
                    'gridLine' => '#D4D7DB',
                    'inputBackground' => '#FFFFFF',
                    'inputBorder' => '#ABADB0',
                    'buttonBackground' => 'linear-gradient(to bottom, #F4F5F7 0%, #DADCE0 100%)',
                    'buttonBackgroundHover' => 'linear-gradient(to bottom, #F8F9FB 0%, #E2E4E8 100%)',
                    'buttonBackgroundPressed' => 'linear-gradient(to bottom, #CBCDD2 0%, #D8DADD 100%)',
                    'buttonBorder' => '#ABADB0',
                ]))
            ->navigationGroups([
                NavigationGroup::make()
                    ->label('Aves e Lotes'),

                NavigationGroup::make()
                    ->label('Ovos, Vendas e Financeiro'),

                NavigationGroup::make()
                    ->label('Ração e Alimentação'),

                NavigationGroup::make()
                    ->label('Vacinas'),

                NavigationGroup::make()
                    ->label('Câmaras e Inteligência Artificial')
                    ->collapsed(),

                NavigationGroup::make()
                    ->label('Relatórios'),

                NavigationGroup::make()
                    ->label('Administração')
                    ->collapsed(),
            ])->databaseNotifications()
            ->databaseNotificationsPolling('30s')
            ->plugin(

                FilamentChatPlugin::make()
                    // Who can be written to and added to groups. Default: everybody in the users table.
                    ->users(function (Builder $query): Builder {
                        $authUser = auth()->user();

                        $query->whereHas('roles');


                        if (! $authUser) {
                            return $query->whereRaw('1 = 0');
                        }

                        // Admin vê todos os utilizadores ativos
                        if ($authUser->hasRole('admin')) {
                            return $query;
                        }

                        // Demais utilizadores veem apenas os da mesma exploração (farm_id)
                        return $query->where('farm_id', $authUser->farm_id);
                    })
            );
    }
}
