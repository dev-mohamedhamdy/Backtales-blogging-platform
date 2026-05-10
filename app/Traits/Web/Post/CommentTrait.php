<?php

namespace App\Traits\Web\Post;

use App\Events\Web\ReportEvent;
use App\Models\Web\Comments\Comment;
use App\Models\Web\Comments\CommentInteraction;
use App\Models\Web\Comments\CommentReport;
use Illuminate\Support\Facades\Auth;

/**
 * Provides reusable comment operations for post pages.
 *
 * This trait encapsulates the core comment business logic used by web controllers:
 * - Creating comments
 * - Fetching and sorting comments with aggregated interaction counts
 * - Handling comment likes/dislikes (mutually exclusive)
 * - Deleting user-owned comments
 * - Reporting comments
 *
 * Expected context:
 * - The consuming class should provide an authenticated user instance (e.g., $this->user).
 * - Requests are typically AJAX-driven and validated at the request layer.
 */
trait CommentTrait {
    /**
     * Create a comment and prepare all records needed to re-render the comments section.
     *
     * Returned payload includes:
     * - commentCreated: the created Comment model instance (or false on failure)
     * - comments: a collection of comments for the post, including likes/dislikes counts
     * - userCommentsAction: map of comment_id => interaction type for the current user
     * - userReports: map of comment_id => user_id for comments reported by the current user
     *
     * Notes:
     * - Comments are ordered to prioritize the current user's comments first (when authenticated),
     *   then by popularity (likes_count), then by recency (created_at).
     *
     * @param  mixed  $request  A validated request containing post_id and comment content
     * @return array<string, mixed>
     */
    public function sendCommentRecords($request): array {
        // 1) Create the comment record
        $commentCreated = Comment::create([
            'content' => $request->comment,
            'user_id' => $this->user->id,
            'post_id' => $request->post_id,
        ]);

        // 2) Fetch post comments with aggregated interaction counts
        $comments = Comment::where('post_id', $request->post_id)
            ->withCount(['interactions as likes_count' => fn ($q) => $q->where('type', 'like')])
            ->withCount(['interactions as dislikes_count' => fn ($q) => $q->where('type', 'dislike')])
            ->when(Auth::check(), function ($q) {
                // Pin current user's comments first, and order them by newest
                $q->orderByRaw('user_id = ? DESC', [$this->user->id])
                  ->orderByRaw('CASE WHEN user_id = ? THEN created_at END DESC', [$this->user->id]);
            })
            // Then prioritize popular comments, and finally newest comments
            ->orderByDesc('likes_count')
            ->orderByDesc('created_at')
            ->get();

        // 3) Fetch current user's interactions on comments (like/dislike) for UI state
        $userCommentsAction = CommentInteraction::where('user_id', $this->user->id)
            ->pluck('type', 'comment_id')
            ->toArray();

        // 4) Fetch current user's reported comments for UI state
        $userReports = CommentReport::where('user_id', $this->user->id)
            ->pluck('user_id', 'comment_id')
            ->toArray();

        return [
            'commentCreated' => $commentCreated,
            'comments' => $comments,
            'userCommentsAction' => $userCommentsAction,
            'userReports' => $userReports,
        ];
    }

    /**
     * Apply a like/unlike action for a comment.
     *
     * Business rules:
     * - Like and dislike are mutually exclusive; applying one removes the other.
     * - Supported request types: "like" and "unLike".
     *
     * @param  mixed  $request  Must include comment_id and type
     * @return void
     */
    public function like($request){
        if ($request->type === 'like') {
            // Remove existing dislike (mutual exclusivity)
            CommentInteraction::where([
                'user_id'    => $this->user->id,
                'comment_id' => $request->comment_id,
                'type'       => 'dislike',
            ])->delete();

            // Create like if missing
            CommentInteraction::firstOrCreate([
                'user_id'    => $this->user->id,
                'comment_id' => $request->comment_id,
                'type'       => 'like',
            ]);
        }

        if ($request->type === 'unLike') {
            // Remove existing like
            CommentInteraction::where([
                'user_id'    => $this->user->id,
                'comment_id' => $request->comment_id,
                'type'       => 'like',
            ])->delete();
        }
    }

    /**
     * Apply a dislike/un-dislike action for a comment.
     *
     * Business rules:
     * - Like and dislike are mutually exclusive; applying one removes the other.
     * - Supported request types: "dislike" and "unDislike".
     *
     * @param  mixed  $request  Must include comment_id and type
     * @return void
     */
    public function dislike($request){
        if ($request->type === 'dislike') {
            // Remove existing like (mutual exclusivity)
            CommentInteraction::where([
                'user_id'    => $this->user->id,
                'comment_id' => $request->comment_id,
                'type'       => 'like',
            ])->delete();

            // Create dislike if missing
            CommentInteraction::firstOrCreate([
                'user_id'    => $this->user->id,
                'comment_id' => $request->comment_id,
                'type'       => 'dislike',
            ]);
        }

        if ($request->type === 'unDislike') {
            // Remove existing dislike
            CommentInteraction::where([
                'user_id'    => $this->user->id,
                'comment_id' => $request->comment_id,
                'type'       => 'dislike',
            ])->delete();
        }
    }

    /**
     * Delete a comment owned by the authenticated user.
     *
     * Returns JSON indicating:
     * - status: whether deletion succeeded
     * - commentsExists: whether the post still has comments (for UI empty-state handling)
     *
     * @param  mixed  $request  Must include comment_id and post_id
     * @return \Illuminate\Http\JsonResponse|null
     */
    public function deleteComment($request){
        $comment = Comment::where('id', $request->comment_id)
            ->where('user_id', $this->user->id)
            ->first();

        if ($comment) {
            $commentDeleted = $comment->delete();

            return $commentDeleted
                ? response()->json([
                    'status' => true,
                    'commentsExists' => Comment::where('post_id', $request->post_id)->exists(),
                ])
                : response()->json(['status' => false]);
        }

        return null;
    }

    /**
     * Report a comment for moderation.
     *
     * Uses firstOrCreate to prevent duplicate reports by the same user
     * on the same comment.
     *
     * @param  mixed  $request  Must include comment_id and report key
     * @return \Illuminate\Http\JsonResponse
     */
    public function report($request){
        $reported = CommentReport::firstOrCreate(
            [
                'comment_id' => $request->comment_id,
                'user_id'    => $this->user->id,
            ],
            [
                'report'     => in_array($request->report, config('reports')) ? $request->report : null,
            ]
        );

        if($reported){
            event(new ReportEvent(null, 'add'));
            return response()->json(['status' => true]);
        }
        return response()->json(['status' => false]);
    }
}