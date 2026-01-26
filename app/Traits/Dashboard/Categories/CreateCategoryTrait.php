<?php

namespace App\Traits\Dashboard\Categories;

use App\Models\Dashboard\Categories\Category;

trait CreateCategoryTrait {
    // Trait method to handle creating a new category
    public function createCategory($request){
        // Generate a unique image name using timestamp and random number
        $imageName = time().rand(1000,9999).'.'.$request->image->extension();
        // Store the uploaded image in the specified path
        $request->image->storeAs('dashboard/assets/images/categories', $imageName);

        // Create the category record in the database
        $hasCreated = Category::create([
            'name'        => $request->name,
            'description' => $request->description,
            'image'       => $imageName,
        ]);

        // Show a success or error notification based on the creation result
        $hasCreated
            ? connectify('success', __('dashboard/popup-messages.create-category.created_title'), __('dashboard/popup-messages.create-category.created_message'))
            : connectify('error', __('dashboard/popup-messages.create-category.creation_failed_title'), __('dashboard/popup-messages.create-category.creation_failed_message'));
    }
}
