<?php

namespace App\Traits\Dashboard\Users;

use App\Models\Web\Users\User;

trait ViewUsersTrait {
    /**
     * Get a filtered and paginated list of users.
     *
     * This method:
     * - Builds a base users query
     * - Applies a flexible search filter if a search term is provided
     * - Supports searching by:
     *   - First name
     *   - Last name
     *   - Full name (first + last)
     *   - Email
     *   - Status
     *   - Creation date
     * - Returns paginated results (5 users per page)
     *
     * @param  mixed  $request  The incoming request containing search parameters
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function users($request) {
        // Start a new query on the User model
        $query = User::query();

        // Apply search filters if a search value exists
        if ($request->filled('search')) {

            // Split the search string into words
            $searchItems = explode(' ', $request->input('search'));

            // First and second words (used for full name search)
            $first = $searchItems[0] ?? null;
            $last  = $searchItems[1] ?? null;

            $query->where(function ($q) use ($searchItems, $first, $last) {

                // If exactly two words are provided, try full name search
                if (count($searchItems) == 2) {
                    $q->orWhere(function ($q2) use ($first, $last) {
                        $q2->where(function ($q3) use ($first, $last) {
                            $q3->where('f_name', 'like', "%{$first}%")
                               ->where('l_name', 'like', "%{$last}%");
                        });
                    });
                }
                // Otherwise, search each word individually
                else {
                    foreach ($searchItems as $item) {
                        $item = trim($item);

                        // Skip empty search values
                        if ($item === '') {
                            continue;
                        }

                        $q->orWhere(function ($q2) use ($item) {
                            $q2->where('f_name', 'like', "%{$item}%")
                               ->orWhere('l_name', 'like', "%{$item}%")
                               ->orWhere('email', 'like', "%{$item}%")
                               ->orWhere('status', 'like', "{$item}%")
                               ->orWhere('created_at', 'like', "%{$item}%");
                        });
                    }
                }
            });
        }

        // Retrieve users with an aggregated count of reports on their comments, paginated 5 per page
        return $query->withCount(['comments as reports_count' => function ($q) {
            $q->join('comment_reports', 'comments.id', '=', 'comment_reports.comment_id');
        }])
        ->with('profile:id,gender,avatar,user_id')
        ->paginate(5)
        ->onEachSide(0);
    }
}
