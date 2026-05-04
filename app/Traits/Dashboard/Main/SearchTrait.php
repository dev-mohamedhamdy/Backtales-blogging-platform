<?php

namespace App\Traits\Dashboard\Main;

use App\Models\Dashboard\Posts\Post;
use App\Models\Web\Users\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Dashboard\Admins\Admin;
use App\Models\Dashboard\Categories\Category;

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
        $users = collect();
        // 2) Search in users table
        $admins = collect();

        // Allow searching admins and users only if the admin has admin-level access
        if (Gate::forUser(Auth::guard('admin')->user())->allows('admin.access')) {
            $admins = Admin::whereRaw("CONCAT(f_name,' ',l_name) LIKE ?", [$keywordLike])
                ->with('profile:id,avatar,gender,admin_id')
                ->orWhere('f_name', 'LIKE', $keywordLike)
                ->orWhere('l_name', 'LIKE', $keywordLike)
                ->orWhere('email', 'LIKE', $keywordLike)
                ->get();

            $users = User::whereRaw("CONCAT(f_name,' ',l_name) LIKE ?", [$keywordLike])
                ->with('profile:id,avatar,gender,user_id')
                ->orWhere('email', 'LIKE', $keywordLike)
                ->orWhere('f_name', 'LIKE', $keywordLike)
                ->orWhere('l_name', 'LIKE', $keywordLike)
                ->get();
        }

        // 3) Search in categories table
        $categories = Category::where('name', 'LIKE', $keywordLike)
            ->withCount('posts')
            ->get()
            ->map(function ($category) {
                $category->admin_avatars = $category->posts
                    ->unique('admin_id')
                    ->take(3)         
                    ->map(function ($post) {
                        return avatar_url($post->admin, 'dashboard');
                    });
                unset($category->posts);
                return $category;
            });

        // 4) Search in posts table
        $posts = Post::where('title', 'LIKE', $keywordLike)
            ->select('id', 'title', 'post_slug', 'status', 'admin_id', 'category_id', 'created_at')
            ->with(['admin:id,f_name,l_name', 'category:id,name,slug'])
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
