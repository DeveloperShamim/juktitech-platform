<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;
use Spatie\Permission\Models\Role;

use function Laravel\Prompts\password;
use function Laravel\Prompts\select;
use function Laravel\Prompts\text;

/** Create an admin account from the command line. The password is typed in, never stored in code. */
class CreateAdminCommand extends Command
{
    protected $signature = 'jukti:create-admin {--role= : Role name, for example "Super Admin"}';

    protected $description = 'Create an admin panel account';

    public function handle(): int
    {
        $roles = Role::query()->orderBy('id')->pluck('name')->all();

        if ($roles === []) {
            $this->components->error('No roles exist yet. Run "php artisan jukti:install" first.');

            return self::FAILURE;
        }

        $name = text('Full name', required: true, validate: ['name' => 'max:100']);
        $email = text('Email address', required: true, validate: fn (string $value) => $this->validateEmail($value));
        $password = password('Password (at least 10 characters, letters and numbers)', required: true,
            validate: fn (string $value) => $this->validatePassword($value));
        password('Type the password again', required: true,
            validate: fn (string $value) => $value === $password ? null : 'The passwords do not match.');

        $role = $this->option('role');
        if (! in_array($role, $roles, true)) {
            $role = select('Role', $roles, default: User::SUPER_ADMIN);
        }

        $user = User::create([
            'name' => $name,
            'email' => strtolower($email),
            'password' => $password,
            'is_active' => true,
        ]);
        $user->assignRole($role);

        $this->components->info("Admin account created for {$user->email} with the {$role} role. Log in at ".url('/admin/login'));

        return self::SUCCESS;
    }

    private function validateEmail(string $value): ?string
    {
        $validator = Validator::make(['email' => $value], ['email' => ['email', 'max:150', 'unique:users,email']]);

        return $validator->fails() ? $validator->errors()->first('email') : null;
    }

    private function validatePassword(string $value): ?string
    {
        $validator = Validator::make(['password' => $value], ['password' => [Password::min(10)->letters()->numbers()]]);

        return $validator->fails() ? $validator->errors()->first('password') : null;
    }
}
