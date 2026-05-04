<?php

namespace App\Traits\Web\Pages;

use App\Models\Dashboard\Posts\Post;
use App\Models\Web\Comments\CommentInteraction;
use App\Models\Web\Comments\CommentReport;
use App\Models\Web\Post\Follow;
use App\Models\Web\Post\Like;
use App\Models\Web\Post\Save;
use App\Models\Web\Post\Share;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

/**
 * Provides reusable data preparation and interaction handlers
 * for the single post page.
 *
 * Responsibilities:
 * - Building the view model required to render the post page
 *   (related posts, comments, user interaction states, and view counts)
 * - Handling post interactions (like, save, share)
 *
 * Expected context:
 * - The consuming class should expose the authenticated user via $this->user.
 * - Methods are typically invoked from AJAX endpoints or a page controller.
 */
trait PostPageTrait {
    /**
     * Build the data array required to render a single post page.
     *
     * Includes:
     * - Related posts (by category or shared tags)
     * - Comments with aggregated likes/dislikes counts and sorting rules
     * - Current user's comment interactions and reports (for UI state)
     * - Current user's post interaction state (liked/saved/following)
     * - Post views aggregation
     *
     * @param  \App\Models\Dashboard\Posts\Post  $post
     * @return array<string, mixed>
     */
    public function indexRecords($post, $user): array {
        /**
         * 1) Retrieve related posts:
         * - Excludes the current post
         * - Matches either:
         *   a) Same category name
         *   b) Any shared tag IDs (if tags exist)
         * - Ordered by latest and limited to 20 for UI consumption
         */
        $tagIds = $post->tags->pluck('id')->toArray();

        // Base query for candidate posts excluding the current post, with essential fields and relations
        $baseQuery = Post::where('id', '!=', $post->id)
            ->select('id', 'title', 'post_slug', 'image', 'admin_id', 'category_id', 'created_at')
            ->with(['admin:id,f_name,l_name', 'category:id,name,slug'])
            ->take(20);

        // Retrieve related posts based on same category and/or shared tags
        $relatedPosts = (clone $baseQuery)->where('id', '!=', $post->id)
            ->where(function ($query) use ($post, $tagIds) {
                $query->whereHas('category', function ($q) use ($post) {
                    $q->where('name', $post->category->name);
                });

                if (!empty($tagIds)) {
                    $query->orWhereHas('tags', function ($q) use ($tagIds) {
                        $q->whereIn('tags.id', $tagIds);
                    });
                }
            })
            ->with(['admin:id,f_name,l_name','admin.profile:id,avatar,gender,admin_id'])
            ->latest()
            ->get();

        // Fallback: if no related posts found, return random posts (excluding current post)
        if ($relatedPosts->isEmpty()) {
            $relatedPosts = $baseQuery->where('id', '!=', $post->id)->inRandomOrder()->get();
        }

        /**
         * 2) Retrieve comments with interaction aggregates:
         * - Adds likes_count and dislikes_count derived from interactions relation
         * - If authenticated, pins current user's comments first (and newest among them)
         * - Then orders by popularity (likes_count) and recency (created_at)
         */
        $comments = $post->comments()
            ->withCount(['interactions as likes_count' => fn ($q) => $q->where('type', 'like')])
            ->withCount(['interactions as dislikes_count' => fn ($q) => $q->where('type', 'dislike')])
            ->when(Auth::check(), function ($q) use ($user) {
                $q->orderByRaw('user_id = ? DESC', [$user?->id])
                  ->orderByRaw('CASE WHEN user_id = ? THEN created_at END DESC', [$user?->id]);
            })
            ->orderByDesc('likes_count')
            ->with(['user:id,f_name,l_name','user.profile:id,avatar,gender,user_id'])
            ->orderByDesc('created_at')
            ->get();

        /**
         * 3) Fetch current user's comment interactions (like/dislike) for UI state.
         * Result is a map: comment_id => type
         */
        $userCommentsAction = CommentInteraction::where('user_id', $user?->id)
            ->pluck('type', 'comment_id')
            ->toArray();

        /**
         * 4) Fetch current user's comment reports for UI state.
         * Result is a map: comment_id => user_id
         */
        $userReports = CommentReport::where('user_id', $user?->id)
            ->pluck('user_id', 'comment_id')
            ->toArray();

        /**
         * 5) Determine whether the current user has liked this post.
         */
        $is_liked = $post->likes()
            ->where('user_id', $user?->id)
            ->exists();

        /**
         * 6) Determine whether the current user has saved (bookmarked) this post.
         */
        $is_saved = $post->saves()
            ->where('user_id', $user?->id)
            ->exists();

        /**
         * 7) Determine whether the current user is following the post author/admin.
         */
        $is_following = Follow::where('admin_id', $post->admin->id)
            ->where('user_id', $user?->id)
            ->exists();

        /**
         * 8) Aggregate post view count.
         * Assumes each PostView record contains a numeric "count" field.
         */
        $views = $post->views->sum('count');

        return [
            'post' => $post,
            'relatedPosts' => $relatedPosts,
            'comments' => $comments,
            'userCommentsAction' => $userCommentsAction,
            'userReports' => $userReports,
            'is_liked' => $is_liked,
            'is_saved' => $is_saved,
            'is_following' => $is_following,
            'views' => $views,
        ];
    }

    /**
     * Like or unlike a post based on the request "status" flag.
     *
     * Behavior:
     * - status = true  -> creates a like record if it does not exist
     * - status = false -> deletes the existing like record
     *
     * Returns a JSON response to support AJAX UI updates.
     *
     * @param  mixed  $request  Must include post_id and status (boolean)
     * @return \Illuminate\Http\JsonResponse|null
     */
    public function like($request, $user){
        // Ensure the authenticated admin has a verified email address
        if (! Gate::forUser(Auth::user())->allows('user.verified')) {
            return response()->json([
                'type'    => 'error',
                'title'   => 'Email Not Verified',
                'message' => 'Your email address must be verified before performing this action.',
            ]);
        }
        
        if ($request->boolean('status')) {
            $likeCreated = Like::firstOrCreate([
                'user_id' => $user?->id,
                'post_id' => $request->post_id,
            ]);

            return $likeCreated
                ? response()->json(['status' => true])
                : response()->json(['status' => false]);
        }

        if (!$request->boolean('status')) {
            Like::where('user_id', $user?->id)
                ->where('post_id', $request->post_id)
                ->delete();

            // status=false indicates the post is no longer liked
            return response()->json(['status' => false]);
        }

        return null;
    }

    /**
     * Save (bookmark) or unsave a post based on the request "status" flag.
     *
     * Behavior:
     * - status = true  -> creates a save record if it does not exist
     * - status = false -> deletes the existing save record
     *
     * @param  mixed  $request  Must include post_id and status (boolean)
     * @return void
     */
    public function save($request, $user){
        // Ensure the authenticated admin has a verified email address
        if (! Gate::forUser(Auth::user())->allows('user.verified')) {
            return response()->json([
                'type'    => 'error',
                'title'   => 'Email Not Verified',
                'message' => 'Your email address must be verified before performing this action.',
            ]);
        }

        if ($request->boolean('status')) {
            Save::firstOrCreate([
                'user_id' => $user?->id,
                'post_id' => $request->post_id,
            ]);
        }

        if (!$request->boolean('status')) {
            Save::where('user_id', $user?->id)
                ->where('post_id', $request->post_id)
                ->delete();
        }
    }

    /**
     * Record a share action for a post.
     *
     * Uses firstOrCreate to avoid duplicate share records
     * (depending on your intended tracking semantics).
     *
     * @param  mixed  $request  Must include post_id
     * @return void
     */
    public function share($request, $user){
        // Ensure the authenticated admin has a verified email address
        if (! Gate::forUser(Auth::user())->allows('user.verified')) {
            return response()->json([
                'type'    => 'error',
                'title'   => 'Email Not Verified',
                'message' => 'Your email address must be verified before performing this action.',
            ]);
        }

        Share::firstOrCreate([
            'user_id' => $user?->id,
            'post_id' => $request->post_id,
        ]);
    }
}