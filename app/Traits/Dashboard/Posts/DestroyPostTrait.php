<?php

namespace App\Traits\Dashboard\Posts;

use App\Models\Dashboard\Posts\Post;
use Illuminate\Support\Facades\Storage;

trait DestroyPostTrait {

    // Main function to handle post deletion
    public function destroyPost($request){
        
        // Find the post by ID from the request
        $post = Post::find($request->id);

        // Build the full path of the post's image
        $postImagePath = 'dashboard/assets/images/posts/'.$post->image;

        // Check if the image exists in storage and delete it
        if(Storage::disk('public')->exists($postImagePath)){
            Storage::disk('public')->delete($postImagePath);
        }
        
        // Delete the post record from the database
        $post->delete();

        // Return a JSON response indicating success
        return response()->json([
            'type'    => 'success',
            'title'   => __('dashboard/popup-messages.delete-post.deleted_title'),
            'message' => __('dashboard/popup-messages.delete-post.deleted_message')
        ]);     
    }
}
