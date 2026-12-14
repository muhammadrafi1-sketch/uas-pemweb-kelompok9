<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;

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
        Gate::define('manage-users', fn (User $user): bool => $user->isSuperadmin());
        Gate::define('manage-categories', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-products', fn (User $user): bool => $user->canManageProducts());
        Gate::define('manage-orders', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-payments', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-reviews', fn (User $user): bool => $user->isAdmin());
        Schema::defaultStringLength(191);
    }
}
