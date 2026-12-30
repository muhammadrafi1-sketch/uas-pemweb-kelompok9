<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Schema;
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
        Gate::define('manage-users', fn (User $user): bool => $user->isSuperadmin());
        Gate::define('manage-categories', fn (User $user): bool => $user->isSuperadmin());
        Gate::define('manage-products', fn (User $user): bool => $user->canManageProducts());
        Gate::define('delete-products', fn (User $user): bool => $user->isSuperadmin());
        Gate::define('manage-orders', fn (User $user): bool => $user->isAdmin());
        Gate::define('manage-payments', fn (User $user): bool => $user->isAdmin());
        Gate::define('delete-payments', fn (User $user): bool => $user->isSuperadmin());
        Gate::define('manage-reviews', fn (User $user): bool => $user->canModerateReviews());
        Gate::define('delete-reviews', fn (User $user): bool => $user->isSuperadmin());
        Schema::defaultStringLength(191);
    }
}
