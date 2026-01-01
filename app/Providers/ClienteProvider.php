<?php

namespace App\Providers;

use App\Models\Cliente;
use App\Repositories\ClienteRepository;
use App\Repositories\PersonaRepository;
use App\Services\ClienteService;
use App\Services\UserService;
use Illuminate\Support\ServiceProvider;

class ClienteProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton(ClienteRepository::class, function($app){
            return new ClienteRepository($app->make(Cliente::class));
        });

        $this->app->singleton(ClienteService::class, function($app){
            return new ClienteService(
                $app->make(ClienteRepository::class),
                $app->make(PersonaRepository::class),
                $app->make(UserService::class)
            );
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
