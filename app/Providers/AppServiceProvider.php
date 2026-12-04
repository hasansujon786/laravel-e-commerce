<?php

declare(strict_types=1);

namespace App\Providers;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\Gate;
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
        Gate::define('access-admin-panel', function (User $user): bool {
            return $user->role === UserRole::Admin;
        });

        Gate::define('manage-products', function (User $user): bool {
            return $user->hasAnyRole(UserRole::Admin, UserRole::Vendor);
        });
    }
}
