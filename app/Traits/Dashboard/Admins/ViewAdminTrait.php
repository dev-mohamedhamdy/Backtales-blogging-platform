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

        // Apply search filter if provided
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('f_name', 'like', "%{$search}%")
                  ->orWhere('l_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%")
                  ->orWhere('status', 'like', "%{$search}%")
                  ->orWhere('created_at', 'like', "%{$search}%");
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
            $search = $request->input('search');
            $query->where(function($q) use ($search) {
                $q->where('f_name', 'like', "%{$search}%")
                  ->orWhere('l_name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('created_at', 'like', "%{$search}%");
            });
        }

        // Return paginated results, 5 per page, no extra links on sides
        return $query->paginate(5)->onEachSide(0);
    }
}
