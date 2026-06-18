<?php

namespace Conduit;

use Conduit\Contracts\ConnectionStore;
use Conduit\OAuth\GoogleOAuth;
use Conduit\Stores\EloquentConnectionStore;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class ConduitServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/conduit.php', 'conduit');

        $this->app->singleton(GoogleOAuth::class);
        $this->app->singleton(ConnectionStore::class, EloquentConnectionStore::class);

        $this->app->singleton(Conduit::class, fn ($app) => new Conduit(
            $app->make(GoogleOAuth::class),
            $app->make(ConnectionStore::class),
        ));
        $this->app->alias(Conduit::class, 'conduit');
    }

    public function boot(): void
    {
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');

        if (config('conduit.callback.enabled')) {
            Route::group([
                'prefix' => config('conduit.callback.prefix', 'conduit'),
                'middleware' => config('conduit.callback.middleware', ['web']),
            ], fn () => $this->loadRoutesFrom(__DIR__.'/../routes/callbacks.php'));
        }

        if ($this->app->runningInConsole()) {
            $this->publishes([__DIR__.'/../config/conduit.php' => config_path('conduit.php')], 'conduit-config');
            $this->publishes([__DIR__.'/../database/migrations' => database_path('migrations')], 'conduit-migrations');
        }
    }
}
