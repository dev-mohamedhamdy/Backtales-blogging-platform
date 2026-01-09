<?php

use App\Models\Dashboard\Settings\HomeSetting;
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
        Schema::create('home_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_latest_articles')->default(true);
            $table->boolean('is_quote')->default(false);
            $table->string('quote_image', 255)->nullable();
            $table->boolean('is_categorise')->default(true);
            $table->boolean('is_week_top_highlights')->default(true);
            $table->boolean('is_followed_posts')->default(true);
            $table->boolean('is_newsletter')->default(true);
            $table->timestamps();
        });

        // Seed a default HomeSetting record if it does not exist
        HomeSetting::firstOrCreate([
            'id' => 1   
        ],[
            'is_latest_articles'=>true,
            'is_quote'=>false,
            'quote_image'=>null,
            'is_categorise'=>true,
            'is_week_top_highlights'=>true,
            'is_followed_posts'=>true,
            'is_newsletter'=>true,
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('home_settings');
    }
};
