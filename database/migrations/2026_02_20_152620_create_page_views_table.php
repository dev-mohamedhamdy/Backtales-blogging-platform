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
        Schema::create('page_views', function (Blueprint $table) {
            $table->id();

            $table->string('page_key', 190);
            $table->string('viewer_id', 64);
            $table->date('view_date');
            $table->unsignedInteger('count')->default(0);
            $table->timestamps();

            $table->unique(['page_key','viewer_id','view_date']);
            $table->index(['page_key', 'view_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_views');
    }
};
