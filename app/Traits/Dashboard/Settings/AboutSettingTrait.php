<?php

namespace App\Traits\Dashboard\Settings;

use App\Models\Dashboard\Admins\Admin;
use App\Models\Dashboard\Settings\AboutSetting;

/**
 * Trait to handle About Page settings in the Dashboard.
 *
 * Provides methods to:
 *  - Fetch records needed for the About Settings page.
 *  - Update the About Page settings.
 */
trait AboutSettingTrait {
    /**
     * Retrieve data required for the About Settings page.
     *
     * @return array<string, mixed> Array containing team members and about settings
     */
    public function aboutIndexRecords(): array {
        return [
            // Fetch all admins who should be shown in the team
            'adminsTeam'  => Admin::team()->get(),
            
            // Fetch the About settings record (assumes only one exists)
            'aboutSetting' => AboutSetting::first(),
        ];
    }

    /**
     * Update the About Page settings.
     *
     * Updates the 'story' field of the AboutSetting model and
     * sends a success/error notification using the 'connectify' helper.
     *
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function aboutSettingUpdate($request): void {
        // Update the 'story' field of the first AboutSetting record
        $isUpdated = AboutSetting::first()->update([
            'story' => $request->story
        ]);

        // Notify the user whether the update was successful or failed
        $isUpdated
            ? connectify(
                'success',
                __('dashboard/popup-messages.about-setting.settings_updated_title'),
                __('dashboard/popup-messages.about-setting.settings_updated_message')
            )
            : connectify(
                'error',
                __('dashboard/popup-messages.about-setting.update_failed_title'),
                __('dashboard/popup-messages.about-setting.update_failed_message')
            );
    }
}
