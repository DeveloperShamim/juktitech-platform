<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Support/helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Super Admins pass every permission check.
        Gate::before(fn (User $user) => $user->isSuperAdmin() ? true : null);

        // Password reset emails link to the admin reset page.
        ResetPassword::createUrlUsing(fn (User $user, string $token) => route('admin.password.reset', ['token' => $token, 'email' => $user->email]));
    }
}
