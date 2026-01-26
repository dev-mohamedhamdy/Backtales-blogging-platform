<?php

namespace App\Traits\Dashboard\Categories;

use App\Models\Dashboard\Categories\Category;
use App\Models\Dashboard\Posts\Post;
use Illuminate\Support\Facades\Storage;

trait DestroyCategoryTrait {
    // Trait method to handle deleting a category
    public function destroyCategory($request){
        // Find the category by ID
        $category = Category::find($request->id);

        // Only allow deletion if the category exists and is not 'other'
        if ($category && $category->name !== 'other') {

            // Move all related posts to the default category (ID = 1)
            Post::where('category_id', $category->id)->update(['category_id' => 1]); 

            // Build the full path to the category image
            $categoryImagePath = 'dashboard/assets/images/categories/'.$category->image;

            // Check if the image exists in storage and delete it
            if(Storage::disk('public')->exists($categoryImagePath)){
                Storage::disk('public')->delete($categoryImagePath);
            }

            // Delete the category record from the database
            $category->delete();

            // Return JSON response indicating success
            return response()->json([
                'type' => 'success',
                'title' => __('dashboard/popup-messages.delete-category.deleted_title'),
                'message' => __('dashboard/popup-messages.delete-category.deleted_message')
            ]);
        }

        // Return JSON response indicating deletion is blocked
        return response()->json([
            'type' => 'error',
            'title' => __('dashboard/popup-messages.delete-category.action_blocked_title'),
            'message' => __('dashboard/popup-messages.delete-category.action_blocked_message')
        ]);
    }
}
