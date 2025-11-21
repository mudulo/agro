<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Pagination\Paginator;
use Kreait\Firebase\Factory;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        //
        // Firebase auth - configure firebaseConfig.json if needed
        // $auth = (new Factory)
        //     ->withServiceAccount(base_path().'/firebaseConfig.json')
        //     ->createAuth();
        // $this->app->instance('firebaseauth', $auth);

        Paginator::useBootstrap();

    }
}
