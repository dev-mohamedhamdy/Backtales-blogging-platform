<?php

namespace App\Http\Controllers\Web\Views;

use App\Http\Controllers\Controller;
use App\Traits\Web\Views\PageViewsTrait;
use Illuminate\Http\Request;

/**
 * Handles page view tracking for the web layer.
 *
 * This controller acts as a thin HTTP endpoint that delegates
 * view-counting logic to {@see PageViewsTrait}.
 *
 * Typically used for:
 * - Tracking unique page visits
 * - Recording viewer identifiers
 * - Incrementing page view counters
 */
class PageViewsController extends Controller {
    use PageViewsTrait;

    /**
     * Track a page view event.
     *
     * The actual tracking logic (e.g., uniqueness validation,
     * persistence, and counter updates) is handled inside
     * {@see PageViewsTrait::track()}.
     *
     * Expected usage:
     * - AJAX-based request
     * - Receives page identifier and viewer metadata
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\JsonResponse|\Illuminate\Http\Response|mixed
     */
    public function trackViews(Request $request){
        return $this->track($request);
    }
}