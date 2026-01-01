<?php

namespace App\Providers;

use App\Models\Almacen;
use App\Repositories\AlmacenRepository;
use App\Services\AlmacenService;
use Illuminate\Support\ServiceProvider;

class AlmacenProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(AlmacenRepository::class, function($app){
            return new AlmacenRepository($app->make(Almacen::class));
        });

        $this->app->singleton(AlmacenService::class, function($app){
            return new AlmacenService($app->make(AlmacenRepository::class));
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
