<?php

namespace App\Http\Controllers\Web\Users;

use App\Http\Controllers\Controller;
use App\Traits\Web\Users\ManagesPostInteractionsTrait;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Handles rendering of the authenticated user's profile page.
 *
 * Responsibilities:
 * - Fetching the currently authenticated user
 * - Preparing post interaction data (likes, saves, etc.)
 * - Returning either a full profile view or an AJAX-rendered partial
 *
 * Data preparation logic is delegated to {@see ManagesPostInteractionsTrait}.
 */
class UserProfileController extends Controller {
    use ManagesPostInteractionsTrait;

    /**
     * Display the authenticated user's profile.
     *
     * Behavior:
     * - For standard requests: returns the full profile page view.
     * - For AJAX requests: returns only the interaction posts component HTML.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\View\View|string
     */
    public function index(Request $request){
        // Retrieve the currently authenticated user
        $user = Auth::user();

        // Prepare interaction-related records for the profile page
        $records = $this->indexRecords($user);

        return $request->ajax()
            ? view('Web.components.Pages.user-interaction-posts', $records)->render()
            : view('Web.Pages.user-profile', ['user' => $user, ...$records]);
    }
}