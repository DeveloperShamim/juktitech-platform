<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Frees the login emails of admins removed before removal started doing this, so the addresses can be reused. */
return new class extends Migration
{
    public function up(): void
    {
        DB::table('users')
            ->whereNotNull('deleted_at')
            ->where('email', 'not like', '%#removed-%')
            ->orderBy('id')
            ->get(['id', 'email'])
            ->each(fn ($user) => DB::table('users')->where('id', $user->id)->update(['email' => $user->email.'#removed-'.$user->id]));
    }

    public function down(): void
    {
        // Left as is: restoring an employee from the admin panel puts the email back.
    }
};
