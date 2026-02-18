<?php

namespace App\Providers;

use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;
use Stephenjude\FilamentFeatureFlag\Events\FeatureSegmentModified;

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
        Event::listen(FeatureSegmentModified::class, function ($event) {
            \Log::info(json_encode($event));
            \Log::info('Feature segment modified event fired');
        });
    }
}
