<?php

namespace App\Models\Dashboard\Posts;

use App\Models\Dashboard\Admins\Admin;
use App\Models\Dashboard\Categories\Category;
use App\Models\Web\Comments\Comment;
use App\Models\Web\Post\Like;
use App\Models\Web\Post\Save;
use App\Models\Web\Post\Share;
use App\Models\Web\Views\PostView;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Spatie\Translatable\HasTranslations;

class Post extends Model {
    use HasUuids, HasTranslations;

    // Fields that can be translated
    public array $translatable = [
        'title', 'description', 'content'
    ];

    // Allow mass assignment on all fields
    protected $guarded = [];

    // Use 'post_slug' for route model binding instead of the default 'id'
    public function getRouteKeyName() {
        return 'post_slug';
    }

    /**
     * Get the admin (author) who created the post.
     *
     * Defines an inverse one-to-many relationship with Admin,
     * indicating that a post belongs to a single admin.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function admin() {
        return $this->belongsTo(Admin::class);
    }

    /**
     * Get the category that this post belongs to.
     *
     * Defines an inverse one-to-many relationship with Category,
     * indicating that a post belongs to a single category.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category() {
        return $this->belongsTo(Category::class);
    }

    /**
     * Get all tags associated with the post.
     *
     * Defines a many-to-many relationship with Tag,
     * indicating that a post can have multiple tags and vice versa.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function tags(){
        return $this->belongsToMany(Tag::class,'post_tag');
    }

    /**
     * Get all comments associated with this post.
     *
     * Defines a one-to-many relationship between the post
     * and its related comments.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function comments(){
        return $this->hasMany(Comment::class);
    }

    /**
     * Get all like interactions associated with this post.
     *
     * Represents users who liked the post.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function likes(){
        return $this->hasMany(Like::class);
    }

    /**
     * Get all save interactions associated with this post.
     *
     * Represents users who saved/bookmarked the post.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function saves(){
        return $this->hasMany(Save::class);
    }

    /**
     * Get all share interactions associated with this post.
     *
     * Tracks share events related to the post.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function shares(){
        return $this->hasMany(Share::class);
    }

    /**
     * Get all recorded views for this post.
     *
     * Used for tracking impressions and analytics.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function views(){
        return $this->hasMany(PostView::class);
    }

    /**
     * The "booted" method of the model.
     *
     * Responsibilities:
     * - Apply a global scope to restrict queries to published posts (status = 'live')
     *   outside dashboard routes.
     * - Invalidate relevant cache keys on model save/delete events to keep data fresh.
     *
     * Notes:
     * - Dashboard routes are excluded from the global scope to allow full data access.
     * - Cache invalidation is selective to avoid unnecessary cache clearing.
     *
     * @return void
     */
    protected static function booted()
    {
        // Apply global scope for public routes (exclude dashboard)
        if (!request()->is('*/dashboard/*')) {
            static::addGlobalScope('status', function (Builder $builder) {
                $builder->where('status', 'live');
            });
        }

        // Handle cache invalidation on save
        static::saved(function ($post) {
            // Clear general post-related caches
            Cache::forget('total_posts');
            Cache::forget('dash_latest_posts');
            Cache::forget('home_latest_posts');
            Cache::forget('home_followed_demo');
            Cache::forget('home_weekly_top_posts');

            // Clear header cache if flag changed or enabled
            if ($post->wasChanged('show_in_header') || $post->show_in_header) {
                Cache::forget('header_posts');
            }
        });

        // Handle cache invalidation on delete
        static::deleted(function ($post) {
            // Clear general post-related caches
            Cache::forget('total_posts');
            Cache::forget('dash_latest_posts');
            Cache::forget('home_latest_posts');
            Cache::forget('home_followed_demo');
            Cache::forget('home_weekly_top_posts');

            // Clear header cache if the deleted post was in header
            if ($post->show_in_header) {
                Cache::forget('header_posts');
            }
        });
    }
}
