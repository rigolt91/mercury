<?php

namespace Rigolt91\MercuryLaravel;

use Illuminate\Support\ServiceProvider;

class MercuryLaravelServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/mercury.php',
            'mercury'
        );

        $this->app->singleton(MercuryClient::class, function ($app) {
            return new MercuryClient(
                $app['config']['mercury.api_key'],
                $app['config']['mercury.base_url'] ?? 'https://api.mercury.com'
            );
        });

        $this->app->bind('mercury', function ($app) {
            return $app[MercuryClient::class];
        });
    }

    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/mercury.php' => config_path('mercury.php'),
            ], 'mercury-config');
        }
    }
}