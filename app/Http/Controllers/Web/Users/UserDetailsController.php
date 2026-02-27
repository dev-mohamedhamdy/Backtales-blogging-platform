<?php

namespace App\Http\Controllers\Web\Users;

use App\Http\Controllers\Controller;
use App\Models\Web\Users\User;
use App\Traits\Web\Users\ManagesPostInteractionsTrait;
use Illuminate\Http\Request;

/**
 * Handles rendering of a user's public profile details page.
 *
 * Responsibilities:
 * - Preparing user-related interaction data (likes, saves, etc.)
 * - Returning either a full page view or a partial AJAX-rendered component
 *
 * Core data preparation logic is delegated to {@see ManagesPostInteractionsTrait}.
 */
class UserDetailsController extends Controller {
    use ManagesPostInteractionsTrait;

    /**
     * Display the user details page.
     *
     * Behavior:
     * - For standard requests: returns the full user details page.
     * - For AJAX requests: returns only the interaction posts component HTML.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Web\Users\User  $user  Route model binding instance
     * @return \Illuminate\View\View|string
     */
    public function index(Request $request, User $user){
        // Prepare user-related post interaction records
        $records = $this->indexRecords($user);

        return $request->ajax()
            ? view('Web.components.Pages.user-interaction-posts', $records)->render()
            : view('Web.Pages.user-details', ['user' => $user, ...$records]);
    }
}