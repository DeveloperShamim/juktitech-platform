<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/* Customers, Free Website campaign applications and contact messages. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->string('business_name', 150)->nullable();
            $table->string('phone', 20)->index();
            $table->string('email', 150)->nullable()->index();
            $table->string('address', 255)->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('campaign_applications', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 30)->unique();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 100);
            $table->string('business_name', 150);
            $table->string('phone', 20)->index();
            $table->string('email', 150)->nullable();
            $table->string('business_type', 30);
            $table->text('requirements');
            $table->text('message')->nullable();
            $table->string('locale', 5)->default('bn');
            $table->string('review_status', 20)->default('new')->index();
            $table->string('selection_status', 20)->default('pending')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name', 100);
            $table->string('phone', 20)->nullable();
            $table->string('email', 150)->nullable();
            $table->string('subject', 150)->nullable();
            $table->text('message');
            $table->string('locale', 5)->default('bn');
            $table->string('status', 20)->default('new')->index();
            $table->text('admin_notes')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('campaign_applications');
        Schema::dropIfExists('customers');
    }
};
