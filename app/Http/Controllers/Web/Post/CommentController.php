<?php

namespace App\Http\Controllers\Web\Post;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Post\CommentRequest;
use App\Traits\Web\Post\CommentTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

/**
 * Manages comment actions for post pages (AJAX endpoints).
 *
 * This controller delegates most business logic to {@see CommentTrait} and
 * returns JSON responses that the front-end can render/update directly.
 */
class CommentController extends Controller {
    use CommentTrait;

    /**
     * The currently authenticated user (if any).
     *
     * Note: This is captured at controller instantiation time.
     * If you rely on middleware/guards that may authenticate later in the request,
     * consider resolving the user inside each method instead.
     *
     * @var \Illuminate\Contracts\Auth\Authenticatable|null
     */
    public $user;

    /**
     * Create a new controller instance and bind the authenticated user.
     */
    public function __construct(){
        $this->user = Auth::user();
    }

    /**
     * Store a new comment and return an HTML fragment for the updated comments block.
     *
     * Uses {@see CommentTrait::sendCommentRecords()} to create the comment and prepare
     * the data required by the view.
     *
     * Response shape (success):
     * - status: bool
     * - body: string (rendered HTML)
     *
     * @param  \App\Http\Requests\Web\Post\CommentRequest  $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendComment(CommentRequest $request){
        $records = $this->sendCommentRecords($request);

        return $records['commentCreated']
            ? response()->json([
                'status' => true,
                'body' => view(
                    'Web.components.Pages.post-comments',
                    Arr::except($records, ['commentCreated'])
                )->render(),
            ])
            : response()->json(['status' => false]);
    }

    /**
     * Toggle/perform a "like" action for a comment.
     *
     * Delegates to {@see CommentTrait::like()}.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed
     */
    public function commentLikes(Request $request){
        return $this->like($request);
    }

    /**
     * Toggle/perform a "dislike" action for a comment.
     *
     * Delegates to {@see CommentTrait::dislike()}.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed
     */
    public function commentDislikes(Request $request){
        return $this->dislike($request);
    }

    /**
     * Delete a comment.
     *
     * Delegates to {@see CommentTrait::deleteComment()}.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed
     */
    public function destroyComment(Request $request){
        return $this->deleteComment($request);
    }

    /**
     * Report a comment (abuse/spam/etc).
     *
     * Delegates to {@see CommentTrait::report()}.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed
     */
    public function reportComment(Request $request){
        return $this->report($request);
    }
}