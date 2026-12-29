<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Middleware\RedirectIfAuthenticated;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Gate::define('admin', fn (User $user) => $user->isAdmin());

        // Sudah login lalu klik Masuk: arahkan ke dashboard
        RedirectIfAuthenticated::redirectUsing(
            fn ($request) => $request->user()->isAdmin() ? '/dashboard-admin' : '/dashboard-user'
        );
    }
}
