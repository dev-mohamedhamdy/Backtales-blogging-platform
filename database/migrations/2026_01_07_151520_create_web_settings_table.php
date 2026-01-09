<?php

use App\Models\Dashboard\Settings\WebSetting;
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
        Schema::create('web_settings', function (Blueprint $table) {
            $table->id();

            // Logos
            $table->string('logo', 255)->nullable();
            $table->string('logo_light', 255)->nullable();

            // Meta SEO
            $table->text('meta_description');
            $table->text('meta_keywords');

            // Footer description
            $table->boolean('is_footer_description')->default(false);
            $table->longText('footer_description')->nullable();

            // Social media toggles & URLs
            $table->boolean('is_facebook')->default(false);
            $table->string('facebook_url', 255)->nullable();

            $table->boolean('is_twitter')->default(false);
            $table->string('twitter_url', 255)->nullable();

            $table->boolean('is_linkedin')->default(false);
            $table->string('linkedin_url', 255)->nullable();

            $table->boolean('is_youtube')->default(false);
            $table->string('youtube_url', 255)->nullable();

            // Copyright
            $table->string('copyright_text', 150);
        });

        // Seed a default WebSetting record if it does not exist
        WebSetting::firstOrCreate([
            'id' => 1
        ],[
        'meta_description' => 'Default website meta description',
        'meta_keywords' => 'laravel, php, web development',
        'is_footer_description' => true,
        'footer_description' => 'A professional tech blog delivering insightful programming content, best practices, and real-world development solutions.',
        'is_facebook' => false,
        'is_twitter' => false,
        'is_linkedin' => false,
        'is_youtube' => false,
        'copyright_text' => 'BackTales. All rights reserved',
    ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('web_settings');
    }
};
