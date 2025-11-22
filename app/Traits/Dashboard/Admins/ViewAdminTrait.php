<?php

namespace App\Traits\Dashboard\Admins;

use App\Models\Dashboard\Admins\Admin;

trait ViewAdminTrait {

    /**
     * Retrieve all active admins (excluding requests) with optional search and pagination.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function activeAdmins($request) {
        // Base query: exclude admins with role 'request' and order owner first
        $query = Admin::where('role', '!=', 'request')
            ->orderByRaw("CASE WHEN role = 'owner' THEN 0 ELSE 1 END");

        // Check if the request has a 'search' input
        if ($request->filled('search')) {
            // Split the search string into individual words
            $searchItems = explode(' ', $request->input('search'));
            $first = $searchItems[0] ?? null; // First word
            $last  = $searchItems[1] ?? null; // Second word, if exists

            // Apply search filters to the query
            $query->where(function($q) use ($searchItems, $first, $last) {
                // If there are exactly two words, treat them as first and last name
                if (count($searchItems) == 2) {
                    $q->orWhere(function($q2) use ($first, $last) {
                        $q2->where(function($q3) use ($first, $last) {
                            $q3->where('f_name', 'like', "%{$first}%")
                            ->where('l_name', 'like', "%{$last}%");
                        });
                    });
                } else {
                    // Otherwise, search each word across multiple columns
                    foreach ($searchItems as $item) {
                        $item = trim($item);
                        if ($item === '') continue; // Skip empty strings

                        $q->orWhere(function($q2) use ($item) {
                            $q2->where('f_name', 'like', "%{$item}%")
                            ->orWhere('l_name', 'like', "%{$item}%")
                            ->orWhere('email', 'like', "%{$item}%")
                            ->orWhere('role', 'like', "%{$item}%")
                            ->orWhere('status', 'like', "%{$item}%")
                            ->orWhere('created_at', 'like', "%{$item}%");
                        });
                    }
                }
            });
        }

        // Return paginated results, 5 per page, no extra links on sides
        return $query->paginate(5)->onEachSide(0);
    }

    /**
     * Retrieve all pending admin requests with optional search and pagination.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Contracts\Pagination\LengthAwarePaginator
     */
    public function pendingAdmins($request) {
        // Base query: only admins with role 'request'
        $query = Admin::where('role', 'request');

        // Apply search filter if provided
        if ($request->filled('search')) {
            $searchItems = explode(' ', $request->input('search'));
            $first = $searchItems[0] ?? null;
            $last  = $searchItems[1] ?? null;
            $query->where(function($q) use ($searchItems, $first, $last) {
                if (count($searchItems) == 2) {
                    $q->orWhere(function($q2) use ($first, $last) {
                        $q2->where(function($q3) use ($first, $last) {
                            $q3->where('f_name', 'like', "%{$first}%")
                            ->where('l_name', 'like', "%{$last}%");
                        });
                    });
                }else{
                    foreach ($searchItems as $item) {
                        $item = trim($item);
                        if ($item === '') continue;
                        $q->orWhere(function($q2) use ($item) {
                            $q2->where('f_name', 'like', "%{$item}%")
                            ->orWhere('l_name', 'like', "%{$item}%")
                            ->orWhere('email', 'like', "%{$item}%")
                            ->orWhere('created_at', 'like', "%{$item}%");
                        });
                    }
                }
            });
        }

        // Return paginated results, 5 per page, no extra links on sides
        return $query->paginate(5)->onEachSide(0);
    }
}
