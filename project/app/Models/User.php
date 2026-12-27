<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;
use Spatie\Permission\Traits\HasRoles;

/** An admin panel user (employee). There is no public sign-up: admins are added from Admin > Employees. */
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, SoftDeletes;

    public const SUPER_ADMIN = 'Super Admin';

    protected $attributes = ['is_active' => true];

    protected $fillable = ['name', 'email', 'password', 'phone', 'is_active', 'designation', 'department', 'joined_on', 'address', 'notes'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'joined_on' => 'date',
            'is_active' => 'boolean',
            'password' => 'hashed',
        ];
    }

    /** Added to a removed employee's email so the address can be used again. */
    public const REMOVED_EMAIL_MARKER = '#removed-';

    /** The login email without the marker that removal adds. */
    public function originalEmail(): string
    {
        return Str::before($this->email, self::REMOVED_EMAIL_MARKER);
    }

    public function isSuperAdmin(): bool
    {
        return $this->hasRole(self::SUPER_ADMIN);
    }
}
