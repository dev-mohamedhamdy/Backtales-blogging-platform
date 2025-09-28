<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     *
     * Creates the 'admin_security_codes' table to store temporary
     * verification or reset codes for admins.
     */
    public function up(): void {
        Schema::create('admin_security_codes', function (Blueprint $table) {
            $table->id();

            // Foreign key to the admins table (UUID as primary key in admins)
            $table->uuid('admin_id');
            $table->foreign('admin_id')
                  ->references('id')
                  ->on('admins')
                  ->cascadeOnDelete();

            // Security code (e.g., 6-digit number)
            $table->string('code');

            // Type of code: email verification or password reset
            $table->enum('type', ['email_verification', 'reset_password']);

            // Expiration time of the code
            $table->timestamp('expires_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * Drops the 'admin_security_codes' table.
     */
    public function down(): void {
        Schema::dropIfExists('admin_security_codes');
    }
};
