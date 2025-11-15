<?php

namespace App\Http\Controllers\Dashboard\Admins;

use App\Http\Controllers\Controller;

class AdminAccessController extends Controller {
    // Show the page when an admin account is suspended
    public function suspended() {
        return view('Dashboard.Pages.Admins.admin-suspended');
    }

    // Show the page for admins whose requests are still loading/pending
    public function loadingRequest() {
        return view('Dashboard.Pages.Admins.admin-loading-request');
    }
}