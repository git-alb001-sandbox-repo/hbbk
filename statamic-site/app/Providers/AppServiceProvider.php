<?php

namespace App\Providers;

use App\Modifiers\GroupEventsByMonth;
use App\Scopes\PastEvents;
use App\Scopes\UpcomingEvents;
use Illuminate\Support\Carbon;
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
        Carbon::setLocale(config('app.locale'));

        UpcomingEvents::register();
        PastEvents::register();
        GroupEventsByMonth::register();
    }
}
