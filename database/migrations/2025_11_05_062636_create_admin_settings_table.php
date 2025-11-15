<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
         Schema::create('admin_settings', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('admin_id');
            $table->foreign('admin_id')->references('id')->on('admins')->onDelete('cascade');

            $table->boolean('daily_activity')->default(false);
            $table->boolean('weekly_report')->default(false);
            $table->boolean('password_change')->default(false);
            $table->boolean('failed_login')->default(false);
            $table->boolean('login_alert')->default(false);

            $table->boolean('show_email')->default(true);
            $table->boolean('show_followers_count')->default(true);
            $table->boolean('show_articals_count')->default(true);

            $table->enum('theme', ['light', 'dark'])->default('light');
            $table->enum('language', ['en', 'ar'])->default('en');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admin_settings');
    }
};
