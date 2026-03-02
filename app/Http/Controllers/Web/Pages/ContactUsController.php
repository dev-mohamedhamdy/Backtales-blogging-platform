<?php

namespace App\Http\Controllers\Web\Pages;

use App\Http\Controllers\Controller;
use App\Models\Dashboard\Settings\ContactSetting;

/**
 * Handles rendering of the public "Contact Us" page.
 *
 * Responsibilities:
 * - Retrieving contact configuration data from the settings table
 * - Passing the contact information to the frontend view
 */
class ContactUsController extends Controller {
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
        $contactUsData = ContactSetting::first();

        return view('Web/Pages/contact-us', compact('contactUsData'));
    }
}