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
        Schema::create('admins', function (Blueprint $table) {
            $table->uuid("id")->primary();
            $table->string("f_name", 50);
            $table->string("l_name", 50);
            $table->string("email", 150)->unique();
            $table->string("password");
            $table->enum("role" , ['owner','admin','writer','request'])->default('request');
            $table->enum("status" , ['active','suspended'])->default('suspended');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
