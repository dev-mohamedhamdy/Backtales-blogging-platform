<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * Add a new nullable timestamp column 'email_verified_at'
     * to the 'admins' table for handling email verification.
     */
    public function up(): void {
        Schema::table('admins', function (Blueprint $table) {
            $table->timestamp('email_verified_at')
                  ->nullable()              // Email may be unverified initially
                  ->after('remember_token'); // Place column after 'remember_token'
        });
    }

    /**
     * Reverse the migrations.
     *
     * Remove the 'email_verified_at' column from the 'admins' table.
     */
    public function down(): void {
        Schema::table('admins', function (Blueprint $table) {
            $table->dropColumn('email_verified_at');
        });
    }
};
