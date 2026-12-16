<?php

namespace App\Providers;

use App\Models\FeedingRecord;
use App\Models\FlockMovement;
use App\Observers\FeedingRecordObserver;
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
        FeedingRecord::observe(FeedingRecordObserver::class);
    }
}
