<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Fields the public site needs to show content exactly as designed:
 * the illustration used when a product or project has no screenshot,
 * the "Sample" label for placeholder items, and a package's
 * "Everything in ..." line. Tags and technical details become bilingual.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->string('mock', 20)->default('site')->after('thumbnail');
            $table->string('thumbnail_small')->nullable()->after('thumbnail');
            $table->boolean('is_sample')->default(false)->after('is_featured');
        });

        Schema::table('pricing_packages', function (Blueprint $table) {
            $table->json('inherits')->nullable()->after('summary');
        });

        Schema::table('portfolio_items', function (Blueprint $table) {
            $table->string('mock', 20)->default('site')->after('image_small');
        });
    }

    public function down(): void
    {
        Schema::table('portfolio_items', fn (Blueprint $table) => $table->dropColumn('mock'));
        Schema::table('pricing_packages', fn (Blueprint $table) => $table->dropColumn('inherits'));
        Schema::table('products', fn (Blueprint $table) => $table->dropColumn(['mock', 'thumbnail_small', 'is_sample']));
    }
};
