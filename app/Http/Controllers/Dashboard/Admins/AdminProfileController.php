<?php

namespace App\Http\Controllers\Dashboard\Admins;

use App\Models\Dashboard\Admins\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Traits\Dashboard\Admins\AdminProfileTrait;
use App\Http\Requests\Dashboard\Admins\AdminSettingsRequest;
use Illuminate\Http\Request;

class AdminProfileController extends Controller {
    use AdminProfileTrait;

    // Store the currently authenticated admin
    public Admin $admin;

    public function __construct(){
        $this->admin = Auth::guard('admin')->user();
    }

    // Show the admin profile page
    public function index(Request $request){
        $admin = $this->admin;
        $posts = $this->admin->posts()->latest()->paginate(9)->onEachSide(0);
        return $request->ajax()
            ? [
                'body' => view('Dashboard/components/Pages/posts-profile', compact('posts'))->render(),
                'isLastPage' => !$posts->hasMorePages(),
            ]
            : view('Dashboard.Pages.Admins.admin-profile', compact('admin', 'posts'));
    }

    // Show the admin profile settings page
    public function profileSettings() {
        $admin = $this->admin;
        return view('Dashboard.Pages.Admins.admin-profile-settings', compact('admin'));
    }

    // Handle profile settings updates based on the request type
    public function profileSettingsUpdate(AdminSettingsRequest $request){
        if($request->type == 'profile'){
            return $this->updateProfile($request);
        }

        if($request->type == 'presonal_info'){
            return $this->updatePresonalInfo($request);
        }

        if($request->type == 'social_links'){
            return $this->updateSocialLinks($request);
        }

        if($request->type == 'update_password'){
            return $this->updatePassword($request);
        }

        if($request->type == 'notification_and_setting_taps'){
            // Update admin notification and settings preferences
            $this->admin->setting()->update([$request->name => json_decode($request->value)]);
        }
    }
}