<?php

namespace App\Traits\Dashboard\Posts;

use App\Models\Dashboard\Posts\Post;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

trait DestroyPostTrait {

    // Main function to handle post deletion
    public function destroyPost($request){
        
        // Find the post by ID from the request
        $post = Post::find($request->id);

        // Check if the current admin is the owner of the post or has 'owner' role
        if($post->admin_id == Auth::guard('admin')->user()->id || Auth::guard('admin')->user()->role == 'owner'){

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
                'title'   => 'Post Deleted',
                'message' => 'The post has been deleted successfully.'
            ]);
        }

        // Return a JSON response indicating permission denied
        return response()->json([
            'type'    => 'error',
            'title'   => 'Permission Denied',
            'message' => 'You do not have permission to delete this post.'
        ]);      
    }
}
