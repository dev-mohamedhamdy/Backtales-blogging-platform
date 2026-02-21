<?php

namespace App\Http\Controllers\Web\Views;

use App\Http\Controllers\Controller;
use App\Traits\Web\Views\PostViewsTrait;
use Illuminate\Http\Request;

/**
 * Handles post-specific view tracking.
 *
 * This controller exposes an endpoint responsible for
 * recording post impressions (views). The underlying
 * tracking logic is delegated to {@see PostViewsTrait}.
 *
 * Common responsibilities handled by the trait may include:
 * - Validating the post identifier
 * - Ensuring unique view tracking (e.g., per viewer/session)
 * - Incrementing post view counters
 */
class PostViewsController extends Controller {
    use PostViewsTrait;

    /**
     * Track a post view event.
     *
     * Typically invoked via an AJAX request containing
     * the post key and viewer-related metadata.
     *
     * The core logic is delegated to {@see PostViewsTrait::track()}.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed
     */
    public function trackViews(Request $request){
        return $this->track($request);
    }
}