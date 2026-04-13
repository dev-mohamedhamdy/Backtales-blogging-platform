<?php

namespace App\Http\Controllers\Web\Users;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Users\EmailSubscriberRequest;
use App\Traits\Dashboard\Users\EmailSubscriberTrait;
use Illuminate\Http\Request;

/**
 * Class EmailSubscriberController
 *
 * Handles email subscription operations for web users.
 * Delegates core business logic to EmailSubscriberTrait
 * to maintain a thin controller and promote reusability.
 */
class EmailSubscriberController extends Controller {

    /**
     * Provides reusable email subscriber logic.
     */
    use EmailSubscriberTrait;
    
    /**
     * Store a new email subscription.
     *
     * Uses a validated request to ensure data integrity,
     * then delegates the persistence logic to the trait.
     *
     * @param  \App\Http\Requests\Web\Users\EmailSubscriberRequest  $request
     * @return mixed
     */
    public function store(EmailSubscriberRequest $request){
        return $this->storeEmail($request);
    }

    /**
     * Remove an existing email subscription.
     *
     * Delegates deletion logic to the trait layer.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return mixed
     */
    public function destroy(Request $request){
        return $this->destroyEmail($request);
    }
}