<?php

namespace App\Providers;

use App\Mail\Transport\PhpMailTransport;
use App\Models\User;
use App\Services\Inbox\ImapMailbox;
use App\Services\Inbox\Mailbox;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        require_once app_path('Support/helpers.php');

        $this->app->bind(Mailbox::class, ImapMailbox::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Super Admins pass every permission check.
        Gate::before(fn (User $user) => $user->isSuperAdmin() ? true : null);

        // Only Super Admins (through the check above) can change roles and their permissions.
        Gate::define('roles.manage', fn (User $user) => false);

        // MAIL_MAILER=phpmail sends with PHP mail(), for hosts that disable proc_open.
        Mail::extend('phpmail', fn () => new PhpMailTransport);

        // Build every link (canonical, hreflang, sitemap) on APP_URL, so a visit through
        // www.juktitech.com never tells Google that the www address is the real one.
        if ($this->app->isProduction() && filled(config('app.url'))) {
            URL::forceRootUrl(config('app.url'));
        }
    }
}
