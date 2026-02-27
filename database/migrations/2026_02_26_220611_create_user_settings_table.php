<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('user_settings', function (Blueprint $table) {
            $table->id();

            // UUID Foreign Key
            $table->uuid('user_id')->unique();
            $table->foreign('user_id')->references('id')->on('users')->cascadeOnDelete();

            $table->boolean('email_login_notification')->default(true);
            $table->boolean('weekly_report')->default(true);
            $table->boolean('show_likes')->default(false);
            $table->boolean('show_shared')->default(false);
            $table->boolean('show_saved')->default(false);
            $table->boolean('show_email_in_profile')->default(true);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_settings');
    }
};
