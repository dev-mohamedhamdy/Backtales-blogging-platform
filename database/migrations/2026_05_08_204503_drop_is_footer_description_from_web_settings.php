<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->dropColumn('is_footer_description');
        });

        // Seed a default WebSetting record if it does not exist
        DB::table('web_settings')->insert([
            'id' => 1,
            'meta_description' => 'Default website meta description',

            'footer_description' => json_encode([
                'en' => 'A professional tech blog delivering insightful programming content, best practices.',
                'ar' => 'مدونة تقنية احترافية تقدم محتوى برمجياً ثاقباً وأفضل الممارسات.',
            ]),

            'is_facebook' => false,
            'is_twitter' => false,
            'is_linkedin' => false,
            'is_youtube' => false,

            'copyright_text' => 'BackTales',
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('web_settings', function (Blueprint $table) {
            $table->boolean('is_footer_description')->default(false);
        });
    }
};
