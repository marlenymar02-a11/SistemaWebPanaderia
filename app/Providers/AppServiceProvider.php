<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Gate;
use Illuminate\Pagination\Paginator;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::useBootstrapFive();

        Gate::before(function ($user, string $ability) {
            return $user->hasRole('administrador') ? true : null;
        });

        Gate::define('administrar-usuarios', function ($user) {
            return $user->hasRole('administrador');
        });
    }
}