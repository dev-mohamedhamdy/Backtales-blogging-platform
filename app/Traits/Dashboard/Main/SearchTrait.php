<?php

namespace App\Traits\Dashboard\Main;

use App\Models\Dashboard\Admins\Admin;
use App\Models\Dashboard\Categories\Category;
use App\Models\Dashboard\Posts\Post;
use App\Models\Dashboard\Users\User;

trait SearchTrait {
    /**
     * Performs a unified search across multiple dashboard models.
     *
     * This method accepts the incoming request, extracts the search keyword,
     * and queries different models (admins, users, categories, posts)
     * for matching records. It supports partial matching using SQL LIKE
     * and full-name matching through CONCAT for first and last names.
     *
     * The results from all models are merged into a single collection.
     *
     * @param \Illuminate\Http\Request $request The HTTP request containing the search keyword.
     * @return \Illuminate\Support\Collection|null A merged collection of search results or null if no keyword is provided.
     */
    public function searchResults($request) {
        // Return null if no search keyword is provided
        if (empty($request->search)) {
            return null;
        }

        // Prepare wildcard keyword for LIKE queries
        $keywordLike = "%{$request->search}%";

        // 1) Search in admins table
        $admins = Admin::whereRaw("CONCAT(f_name,' ',l_name) LIKE ?", [$keywordLike])
            ->orWhere('f_name', 'LIKE', $keywordLike)
            ->orWhere('l_name', 'LIKE', $keywordLike)
            ->orWhere('email', 'LIKE', $keywordLike)
            ->get();

        // 2) Search in users table
        $users = User::whereRaw("CONCAT(f_name,' ',l_name) LIKE ?", [$keywordLike])
            ->orWhere('email', 'LIKE', $keywordLike)
            ->orWhere('f_name', 'LIKE', $keywordLike)
            ->orWhere('l_name', 'LIKE', $keywordLike)
            ->get();

        // 3) Search in categories table
        $categories = Category::where('name', 'LIKE', $keywordLike)->get();

        // 4) Search in posts table
        $posts = Post::where('title', 'LIKE', $keywordLike)
            ->orWhere('description', 'LIKE', $keywordLike)
            ->orWhere('content', 'LIKE', $keywordLike)
            ->get();

        // Merge all result sets into a single collection
        $results = $admins
            ->concat($users)
            ->concat($categories)
            ->concat($posts);

        return $results;
    }
}
