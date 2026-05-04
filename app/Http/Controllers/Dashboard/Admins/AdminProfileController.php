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
        $records = $this->indexRecords($this->admin);
        return $request->ajax()
            ? [
                'body' => view('Dashboard/components/Pages/posts-profile', $records)->render(),
                'isLastPage' => !$records['posts']->hasMorePages(),
            ]
            : view('Dashboard.Pages.Admins.admin-profile', $records);
    }

    // Show the admin profile settings page
    public function profileSettings() {
        $admin = $this->admin->load(['profile', 'setting']);
        return view('Dashboard.Pages.Admins.admin-profile-settings', compact('admin'));
    }

    /**
     * Handle admin profile/settings updates based on the provided "type".
     *
     * Supported types:
     * - profile                        : Update basic profile information
     * - presonal_info                  : Update extended personal information
     * - social_links                   : Update social media links
     * - update_password                : Update account password
     * - notification_and_setting_taps  : Update dynamic settings (JSON-based flags)
     *
     * Notes:
     * - Uses match expression for clear routing of operations.
     * - Wraps execution in try/catch to standardize error responses.
     *
     * @param  \App\Http\Requests\AdminSettingsRequest  $request
     * @return \Illuminate\Http\JsonResponse|mixed
     */
    public function profileSettingsUpdate(AdminSettingsRequest $request){
        try {
            return match ($request->type) {
                'profile'                       => $this->updateProfile($request, $this->admin),
                'presonal_info'                 => $this->updatePresonalInfo($request, $this->admin),
                'social_links'                  => $this->updateSocialLinks($request, $this->admin),
                'update_password'               => $this->updatePassword($request, $this->admin),
                'notification_and_setting_taps' => $this->updateDynamicSettings($request),
                default                         => throw new \Exception('Invalid request type'),
            };
        } catch (\Exception $e) {
            return response()->json(['status' => false, 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Update dynamic admin settings stored in a related settings model.
     *
     * Workflow:
     * - Decode JSON value from request.
     * - Update the corresponding setting key dynamically.
     * - Return success status as JSON response.
     *
     * @param  mixed  $request
     * @return \Illuminate\Http\JsonResponse
     */
    private function updateDynamicSettings($request){
        $value = json_decode($request->value, true);

        $updated = $this->admin->setting()->update([
            $request->name => $value
        ]);

        return response()->json([
            'status'  => (bool) $updated,
            'message' => __('Settings updated successfully')
        ]);
    }
}