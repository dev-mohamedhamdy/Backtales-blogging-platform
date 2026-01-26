<?php

namespace App\Traits\Dashboard\Posts;

use Illuminate\Support\Str;
use App\Models\Dashboard\Posts\Post;
use Illuminate\Support\Facades\Storage;

trait UpdatePostTrait {

    /**
     * Update an existing post.
     *
     * @param  object $request The request containing updated post data
     * @return void
     */
    public function updatePost($request){
        
        // Find the post by ID from the request
        $post = Post::find($request->id);

        // Check if a new image file is uploaded
        if($request->hasFile('image')){

            // Build the current image path
            $postImagePath = 'dashboard/assets/images/posts/'.$post->image;

            // Delete the old image from storage if it exists
            if(Storage::disk('public')->exists($postImagePath)){
                Storage::disk('public')->delete($postImagePath);
            }

            // Generate a unique name for the new image
            $newImageName = time().rand(1000,9999).'.'.$request->image->extension();

            // Store the new image in the specified directory
            $request->image->storeAs('dashboard/assets/images/posts', $newImageName);
        }

        // Update the post's data in the database
        $postUpdated = $post->update([
            'title' => $request->title, // Multilingual title
            'description' => $request->description, // Post description
            'content' => $request->body, // Main content
            'image' => $request->hasFile('image') ? $newImageName : $post->image, // Use new image if uploaded
            'status' => $request->boolean('status') ? 'live' : 'draft', // Convert boolean to status
            'show_in_header' => $request->boolean('show_in_header'), // Show post in header sectio
            'post_slug' => Str::slug($request->title['en'], '-'), // Generate slug from English title
            'category_id' => $request->category, // Update category
        ]);

        // Update or create post tags
        $tagUpdated = $this->createOrUpdatePostTags($post, $request, 'update');

        // Provide feedback to the user using notifications
        $postUpdated && $tagUpdated
            ? connectify('success', __('dashboard/popup-messages.update-post.updated_title'), __('dashboard/popup-messages.update-post.updated_message'))
            : connectify('error', __('dashboard/popup-messages.update-post.update_failed_title'), __('dashboard/popup-messages.update-post.update_failed_message'));        
    }
}
