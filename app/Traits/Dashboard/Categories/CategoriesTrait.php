<?php

namespace App\Traits\Dashboard\Categories;

use App\Models\Dashboard\Categories\Category;

trait CategoriesTrait
{
    public function indexRecord(){

    return Category::withCount('posts')
        ->with(['posts' => function($query) {
            $query->select('id', 'category_id', 'admin_id');
        }, 'posts.admin'])
        ->orderByRaw("CASE WHEN name = 'other' THEN 1 ELSE 0 END")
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
    }

    /**
     * Build the dataset for a category page with its paginated posts.
     */
    public function categoryPosts($category) : array {
        return [
            'category' => $category,
            'posts' => $category->posts()
                ->select('id','title','description','image','post_slug','admin_id','created_at')
                ->with([
                    'admin:id,f_name,l_name',
                    'admin.profile:id,avatar,gender,admin_id'    
                ])
                ->latest()
                ->paginate(10)
                ->onEachSide(0)
        ];
    }
}
