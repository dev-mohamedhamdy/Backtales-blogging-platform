<?php

namespace App\Http\Controllers\Web\Post;

use App\Http\Controllers\Controller;
use App\Traits\Web\Post\FollowTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Handles author follow/unfollow actions.
 *
 * This controller acts as a thin layer that delegates
 * follow-related business logic to {@see FollowTrait}.
 * All responses are expected to be JSON-based (AJAX driven).
 */
class FollowController extends Controller {
    use FollowTrait;

    /**
     * The currently authenticated user instance.
     *
     * Note: The user is resolved during controller instantiation.
     * If authentication state may change during the request lifecycle,
     * consider resolving the user inside the action method instead.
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
     * Toggle or create a follow relationship with an author.
     *
     * Delegates the core logic to {@see FollowTrait::follow()}.
     *
     * Expected behavior:
     * - Creates a follow record if it does not exist
     * - Removes it if already following (toggle behavior)
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed
     */
    public function followAuthor(Request $request){
        return $this->follow($request);
    }
}