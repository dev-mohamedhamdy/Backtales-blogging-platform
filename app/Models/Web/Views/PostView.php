<?php

namespace App\Models\Web\Views;

use App\Models\Dashboard\Posts\Post;
use Illuminate\Database\Eloquent\Model;


class PostView extends Model {
    /**
     * Allow mass assignment for all attributes.
     *
     * Always validate tracking input data at the controller
     * or service layer before persisting records.
     *
     * @var array<int, string>
     */
    protected $guarded = [];

    /**
     * Get the post associated with this view record.
     *
     * Defines an inverse one-to-many relationship.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
}