<?php

namespace App\Traits\Dashboard\Posts;

use Illuminate\Support\Str;
use App\Models\Dashboard\Posts\Post;
use Illuminate\Support\Facades\Auth;

trait CreatePostTrait {
    
    // Main function to handle post creation
    public function createPost($request){
        
        // Generate a unique image name using current timestamp and random number
        $imageName = time().rand(1000,9999).'.'.$request->image->extension();
        
        // Store the uploaded image in the specified directory
        $request->image->storeAs('dashboard/assets/images/posts', $imageName);

        // Create a new post record in the database
        $post = Post::create([
            'title' => $request->title,                   // Post title
            'description' => $request->description,       // Post description
            'content' => $request->body,                  // Main post content
            'image' => $imageName,                        // Image filename
            'status' => $request->boolean('status') ? 'live' : 'draft', // Convert boolean to status string
            'show_in_header' => $request->boolean('show_in_header'), // Show post in header section
            'post_slug' => Str::slug($request->title['en'], '-'), // Generate slug from English title
            'admin_id' => Auth::guard('admin')->user()->id, // Assign the currently logged-in admin ID
            'category_id' =>  $request->category,         // Category ID selected for the post
        ]);

        // Handle creation or updating of post tags
        $tagCreated = $this->createOrUpdatePostTags($post, $request, 'create');

        // Provide user feedback using connectify notifications
        $post && $tagCreated
            ? connectify('success', __('dashboard/popup-messages.create-post.created_title'), __('dashboard/popup-messages.create-post.created_message'))
            : connectify('error', __('dashboard/popup-messages.create-post.creation_failed_title'), __('dashboard/popup-messages.create-post.creation_failed_message'));
    }
}
