<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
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
        // Detector automático de N+1: con PREVENIR_N1=true en el .env,
        // cualquier carga perezosa de una relación lanza una excepción.
        Model::preventLazyLoading((bool) env('PREVENIR_N1', false));
    }
}
