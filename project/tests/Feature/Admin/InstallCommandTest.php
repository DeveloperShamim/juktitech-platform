<?php

namespace Tests\Feature\Admin;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class InstallCommandTest extends TestCase
{
    use RefreshDatabase;

    public function test_install_creates_roles_and_the_first_super_admin(): void
    {
        $this->artisan('jukti:install')
            ->expectsQuestion('Full name', 'Shamim')
            ->expectsQuestion('Email address', 'Owner@Example.com')
            ->expectsQuestion('Password (at least 10 characters, letters and numbers)', 'strongpass123')
            ->expectsQuestion('Type the password again', 'strongpass123')
            ->assertSuccessful();

        $user = User::where('email', 'owner@example.com')->firstOrFail();
        $this->assertTrue($user->isSuperAdmin());
        $this->assertTrue(Hash::check('strongpass123', $user->password));
        $this->assertDatabaseCount('roles', 4);
    }

    public function test_install_does_not_create_a_second_super_admin(): void
    {
        $this->artisan('jukti:install', ['--no-admin' => true])->assertSuccessful();
        User::factory()->create()->assignRole(User::SUPER_ADMIN);

        $this->artisan('jukti:install')->assertSuccessful();

        $this->assertSame(1, User::role(User::SUPER_ADMIN)->count());
    }
}
