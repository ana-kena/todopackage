<?php

namespace Dancycodes\Todopackage;

use Dancy\Todopackage\Facades\AnalyticsFacades;
use Illuminate\Support\ServiceProvider;

class TodopackageServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->bind('todo-analytics', function () {
            return new AnalyticsFacades();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->mergeConfigFrom(__DIR__ ."/../config/analytics.php","analytics");

        $this->publishes([__DIR__ ."/../database/migrations/.."=> database_path("migrations")],"analytics-migrations");

        $this->publishes([__DIR__."/../config/analytics.php"=> config_path("analytics.php")],"analytics-config");

        $this->loadMigrationsFrom(__DIR__ .'/../database/migrations');
    }
}
