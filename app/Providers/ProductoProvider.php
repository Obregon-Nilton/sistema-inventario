<?php

namespace App\Providers;

use App\Models\Producto;
use App\Repositories\ProductoRepository;
use App\Services\AlmacenService;
use App\Services\ProductoService;
use Illuminate\Support\ServiceProvider;

class ProductoProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(ProductoRepository::class, function($app){
            return new ProductoRepository($app->make(Producto::class));
        });

        $this->app->singleton(ProductoService::class, function($app){
            return new ProductoService(
                $app->make(ProductoRepository::class),
                $app->make(AlmacenService::class));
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
