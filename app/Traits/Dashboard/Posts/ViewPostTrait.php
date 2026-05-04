<?php

namespace App\Traits\Dashboard\Posts;

use App\Models\Dashboard\Posts\Post;

trait ViewPostTrait {

    /**
     * Retrieve posts with optional search and sorting.
     *
     * @param  object $request The request containing search/sort parameters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator Paginated posts
     */
    public function posts($request){
        
        // Start a query builder for the Post model
        $query = Post::query();
        
        // Apply search filter if 'search' input is provided
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                // Search in post title, content, and status
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")

                  // Search in related admin's first and last name
                  ->orWhereHas('admin', function ($admin) use ($search) {
                      $searchItems = explode(' ', $search); // Split search into words
                      $first = $searchItems[0] ?? null;    // First word
                      $last  = $searchItems[1] ?? null;    // Second word if exists

                      $admin->where('f_name', 'like', "%{$first}%")
                            ->where('l_name', 'like', "%{$last}%");
                  })

                  // Search in related category name
                  ->orWhereHas('category', function ($category) use ($search) {
                      $category->where('name', 'like', "%{$search}%");
                  });

            });
        }

        // Apply sorting if 'sort' input is provided
        if($request->filled('sort')){
            $direction = $request->sort == 'newest' ? 'DESC' : 'ASC';
            $query->orderBy('created_at', $direction);
        }

        // Default sorting if no 'sort' input is provided
        if(! $request->filled('sort')){
            $query->orderBy('created_at', 'DESC');
        }

        // Return paginated results (5 per page) with no extra pages on each side
        return $query
            ->select('id','post_slug','title','status','created_at','admin_id','category_id')
            ->with([
                'category:id,name,slug',
                'admin:id,f_name,l_name'
            ])
            ->paginate(5)
            ->onEachSide(0);
    }

    /**
     * Retrieve post data along with its comments and aggregated interaction counts.
     */
    public function postRecords($post) : array {

        // Fetch comments with likes/dislikes counts, ordered by popularity then recency
        $comments = $post->comments()
            ->withCount(['interactions as likes_count' => fn ($q) => $q->where('type', 'like')])
            ->withCount(['interactions as dislikes_count' => fn ($q) => $q->where('type', 'dislike')])
            ->orderByDesc('likes_count')
            ->with(['user:id,f_name,l_name','user.profile:id,avatar,gender,user_id'])
            ->orderByDesc('created_at')
            ->get();
            
        return [
            'post' => $post,
            'comments' => $comments
        ];
    }
}
