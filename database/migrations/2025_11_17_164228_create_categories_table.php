<?php

use App\Models\Dashboard\Categories\Category;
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
        Schema::create('categories', function (Blueprint $table) {
            $table->id();
             $table->string('name', 50)->unique();
            $table->string('description', 300);
            $table->string('image', 36);
            $table->timestamps();
        });

        // Ensure the default 'other' category exists in the database
        Category::firstOrCreate([
            'name' => 'other'   
        ],[
            "description" => [
                'en' => 'This category is for public posts or posts whose category has been deleted.',
                'ar' => 'هذه الفئة مخصصة للمشاركات العامة أو المشاركات التي تم حذف فئتها.',
            ],
            "image" => "default_other_image.jpg"
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('categories');
    }
};
