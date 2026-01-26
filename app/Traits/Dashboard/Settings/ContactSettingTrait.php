<?php

namespace App\Traits\Dashboard\Settings;

use App\Models\Dashboard\Settings\ContactSetting;

/**
 * Trait to handle Contact Page settings in the Dashboard.
 *
 * Provides methods to update the contact settings and notify the user.
 */
trait ContactSettingTrait {
    /**
     * Update the Contact Page settings.
     *
     * Updates 'map_path' and 'contact_text' fields in the ContactSetting model.
     * Sends a success or error notification using the 'connectify' helper.
     *
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function contactSettingUpdate($request): void {
        // Update the first ContactSetting record
        $isUpdated = ContactSetting::first()->update([
            'map_path'      => $request->map_path,
            'contact_text'  => $request->contact_text,
        ]);

        // Notify the user whether the update was successful or failed
        $isUpdated
            ? connectify(
                'success',
                __('dashboard/popup-messages.contact-setting.settings_updated_title'),
                __('dashboard/popup-messages.contact-setting.settings_updated_message')
            )
            : connectify(
                'error',
                __('dashboard/popup-messages.contact-setting.update_failed_title'),
                __('dashboard/popup-messages.contact-setting.update_failed_message')
            );
    }
}
