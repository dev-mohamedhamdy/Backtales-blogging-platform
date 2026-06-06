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
        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug')->unique()->after('name');
        });

        DB::table('categories')->insert([
            'name' => 'other',
            'slug' => 'other',
            'description' => json_encode([
                'en' => 'This category is for public posts or posts whose category has been deleted.',
                'ar' => 'هذه الفئة مخصصة للمشاركات العامة أو المشاركات التي تم حذف فئتها.',
            ]),
            'image' => 'default_other_image.jpg',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('categories', function (Blueprint $table) {
            $table->dropColumn('slug');
        });
    }
};
