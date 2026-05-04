<?php

namespace App\Http\Controllers\Web\Pages;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\Pages\ContactUsRequest;
use App\Models\Dashboard\Settings\ContactSetting;
use App\Traits\Web\Pages\ContactUsTrait;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

/**
 * Handles rendering of the public "Contact Us" page.
 *
 * Responsibilities:
 * - Retrieving contact configuration data from the settings table
 * - Passing the contact information to the frontend view
 */
class ContactUsController extends Controller {
    use ContactUsTrait;
    /**
     * Display the Contact Us page.
     *
     * Retrieves the first available ContactSetting record,
     * which is expected to contain contact details such as:
     * - Email
     * - Phone number
     * - Address
     * - Social links
     *
     * @return \Illuminate\View\View
     */
    public function index(){
        $contactUsData = Cache::remember('contact_settings', now()->addDay(), function(){ return ContactSetting::first(); });
        $auth = Auth::user();
        
        return view('Web/Pages/contact-us', compact('contactUsData', 'auth'));
    }

    /**
     * Handle contact form submission.
     */
    public function submitMessage(ContactUsRequest $request){
        return $this->sendMessages($request);
    }
}