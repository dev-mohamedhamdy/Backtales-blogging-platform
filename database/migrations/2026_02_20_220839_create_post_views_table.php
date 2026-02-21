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
        Schema::create('post_views', function (Blueprint $table) {
            $table->id();

            $table->foreignUuid('post_id')->constrained()->cascadeOnDelete();
            $table->string('viewer_id', 64);
            $table->date('view_date');
            $table->unsignedInteger('count')->default(0);
            $table->timestamps();

            $table->unique(['post_id','viewer_id','view_date']);
            $table->index(['post_id', 'view_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('post_views');
    }
};
