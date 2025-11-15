<?php

use App\Models\Dashboard\Admins\Admin;

// Check if there is at least one admin with the role 'owner'
if (!function_exists('has_owner')) {
    function has_owner(){
        return Admin::where('role', 'owner')->exists();
    }
}