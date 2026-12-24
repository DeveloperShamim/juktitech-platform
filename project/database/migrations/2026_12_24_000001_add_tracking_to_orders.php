<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Keeps the buyer's ad attribution (UTM, click IDs, pixel cookies) on each order so the
 * Purchase conversion can be sent later, when an admin verifies the payment.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->json('tracking')->nullable()->after('admin_notes');
            $table->timestamp('purchase_tracked_at')->nullable()->after('tracking');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['tracking', 'purchase_tracked_at']);
        });
    }
};
