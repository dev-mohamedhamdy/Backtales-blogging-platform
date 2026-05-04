<?php

namespace App\Http\Controllers\Web\Pages;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\Posts\Post;
use App\Traits\Web\Pages\PostPageTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

/**
 * Handles single post page rendering and related interactions.
 *
 * Responsibilities:
 * - Displaying a single post page
 * - Handling post interactions (like, save, share)
 *
 * Core business logic is delegated to {@see PostPageTrait}.
 */
class SinglePostController extends Controller {
    use PostPageTrait;

    /**
     * The currently authenticated user instance (if available).
     *
     * Note: The user is resolved at controller instantiation.
     * For stricter authentication handling, consider resolving
     * the user within each action using request()->user().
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
     * Display a single post page.
     *
     * Uses route model binding to resolve the Post instance
     * and delegates data preparation to {@see PostPageTrait::indexRecords()}.
     *
     * @param  \App\Models\Dashboard\Posts\Post  $post
     * @return \Illuminate\View\View
     */
    public function index(Post $post){
        $records = $this->indexRecords($post, $this->user);

        return view('Web.Pages.post', $records);
    }

    /**
     * Handle like/unlike interaction for a post.
     *
     * Delegates to {@see PostPageTrait::like()}.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed
     */
    public function likePost(Request $request){
        return $this->like($request, $this->user);
    }

    /**
     * Handle save/unsave interaction for a post.
     *
     * Delegates to {@see PostPageTrait::save()}.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed
     */
    public function savePost(Request $request){
        return $this->save($request, $this->user);
    }

    /**
     * Handle share tracking for a post.
     *
     * Delegates to {@see PostPageTrait::share()}.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed
     */
    public function sharePost(Request $request){
        return $this->share($request, $this->user);
    }
}