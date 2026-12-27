<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Adds staff profile fields to admin users, so they double as employee records. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('designation', 100)->nullable()->after('phone');
            $table->string('department', 100)->nullable()->after('designation');
            $table->date('joined_on')->nullable()->after('department');
            $table->string('address', 255)->nullable()->after('joined_on');
            $table->text('notes')->nullable()->after('address');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['designation', 'department', 'joined_on', 'address', 'notes']);
        });
    }
};
