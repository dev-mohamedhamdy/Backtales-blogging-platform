<?php

namespace App\Traits\Dashboard\Categories;

use Illuminate\Support\Facades\Storage;

trait UpdateCategoryTrait {
    // Trait method to handle updating a category
    public function updateCategory($request, $category){

        // Prevent changing the name of the default 'other' category
        if($category->name == 'other' && $request->name != 'other'){
            return connectify('error', __('dashboard/popup-messages.update-category.update_failed_title'), __('dashboard/popup-messages.update-category.default_other_name_message'));
        }

        // Handle image upload if a new image is provided
        if($request->hasFile('image')){
            $oldPath = 'dashboard/assets/images/categories/'.$category->image;

            // Delete the old image if it exists and is not the default image
            if(Storage::disk('public')->exists($oldPath)){
                if($category->image != 'default_other_image.jpg') Storage::disk('public')->delete($oldPath);
            }

            // Generate a new unique image name and store the uploaded file
            $newImageName = time().rand(1000,9999).'.'.$request->image->extension();
            $request->image->storeAs('dashboard/assets/images/categories', $newImageName);
        }
        
        // Update the category record with new data
        $hasUpdated = $category->update([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $request->hasFile('image') ? $newImageName : $category->image,
        ]);

        // Show success or error notification based on the update result
        $hasUpdated
            ? connectify('success', __('dashboard/popup-messages.update-category.updated_title'), __('dashboard/popup-messages.update-category.updated_message'))
            : connectify('error', __('dashboard/popup-messages.update-category.update_failed_title'), __('dashboard/popup-messages.update-category.update_failed_message'));
    }
}
