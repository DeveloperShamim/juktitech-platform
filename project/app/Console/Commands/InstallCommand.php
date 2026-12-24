<?php

namespace App\Console\Commands;

use App\Models\User;
use Database\Seeders\RolesAndPermissionsSeeder;
use Database\Seeders\WebsiteContentSeeder;
use Illuminate\Console\Command;

/**
 * Setup and update: create the tables, roles and starting content, import saved
 * applications, and create the first Super Admin.
 * Safe to run again; it never deletes data and skips the admin step if one exists.
 */
class InstallCommand extends Command
{
    protected $signature = 'jukti:install {--no-admin : Skip creating the first Super Admin}';

    protected $description = 'Create the database tables, admin roles and the first Super Admin account';

    public function handle(): int
    {
        $this->components->info('Creating database tables');
        $this->call('migrate', ['--force' => true]);

        $this->components->info('Creating admin roles and permissions');
        $this->call('db:seed', ['--class' => RolesAndPermissionsSeeder::class, '--force' => true]);

        $this->components->info('Loading website content (only into an empty database)');
        $this->call('db:seed', ['--class' => WebsiteContentSeeder::class, '--force' => true]);

        $this->components->info('Importing Free Website applications saved before the database existed');
        $this->call('jukti:import-applications');

        if ($this->option('no-admin')) {
            return self::SUCCESS;
        }

        if (User::role(User::SUPER_ADMIN)->exists()) {
            $this->components->info('A Super Admin already exists. Use "php artisan jukti:create-admin" to add another admin.');

            return self::SUCCESS;
        }

        return $this->call('jukti:create-admin', ['--role' => User::SUPER_ADMIN]);
    }
}
