<?php

namespace App\Providers;

use App\Models\FlockMovement;
use App\Observers\FlockMovementObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        FlockMovement::observe(FlockMovementObserver::class);
    }
}
