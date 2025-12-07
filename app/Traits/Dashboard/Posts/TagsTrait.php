<?php

namespace App\Traits\Dashboard\Posts;

use App\Models\Dashboard\Posts\Tag;

trait TagsTrait
{
    /**
     * Create or update tags associated with a post.
     *
     * @param  object $post   The post model instance
     * @param  object $request The request containing tags
     * @param  string $action  'create' to attach, 'update' to sync tags
     * @return Tag|null        The last created or found tag
     */
    public function createOrUpdatePostTags($post, $request, $action){
        
        // Check if the request has any tags
        if($request->filled('tags')){
            $tagIds = []; // Array to store tag IDs

            // Loop through each tag name from the request
            foreach($request->tags as $tagName){
                
                // Find an existing tag or create a new one
                $tag = Tag::firstOrCreate([
                    'name' => $tagName
                ]);

                // Collect the tag ID for attaching or syncing
                $tagIds[] = $tag->id; 
            }

            // Attach tags to the post if creating, or sync if updating
            $action == 'create'
                ? $post->tags()->attach($tagIds) // Attach new tags without removing existing
                : $post->tags()->sync($tagIds);  // Sync tags, removing old ones not in the list
        }

        // Return the last processed tag
        return $tag ?? null;
    }
}
