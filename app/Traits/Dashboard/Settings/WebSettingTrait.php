<?php

namespace App\Traits\Dashboard\Settings;

use App\Models\Dashboard\Settings\WebSetting;
use Illuminate\Support\Facades\Storage;

/**
 * Trait to handle Web Page settings in the Dashboard.
 *
 * Provides a method to update web settings including logos, meta data, social links, and footer text.
 */
trait WebSettingTrait {
    /**
     * Update the Web Page settings.
     *
     * Handles:
     *  - Updating main and light logos (deleting old ones if they exist)
     *  - Updating meta description and keywords
     *  - Toggling footer description and social links
     *  - Updating footer copyright text
     *
     * @param \Illuminate\Http\Request $request
     * @return void
     */
    public function webSettingUpdate($request): void {
        /**
         * Helper function to store a new logo and delete the old one if it exists.
         *
         * @param string|null $logo Existing logo filename
         * @param \Illuminate\Http\UploadedFile $file Uploaded logo file
         * @return string New logo filename
         */
        function storeImage($image, $file): string {
            $path = 'dashboard/assets/images/web-setting/';
            
            // Delete old image if it exists
            if ($image && Storage::disk('public')->exists($path . $image)) {
                Storage::disk('public')->delete($path . $image);
            }

            // Generate unique filename and store new image
            $imageName = time() . rand(1000, 9999) . '.' . $file->extension();
            $file->storeAs($path, $imageName);

            return $imageName;
        }

        // Fetch the first WebSetting record (assumes only one exists)
        $webSetting = WebSetting::first();

        // Process new images if uploaded
        $logo       = $request->hasFile('logo') ? storeImage($webSetting->logo, $request->logo) : $webSetting->logo;
        $logo_light = $request->hasFile('logo_light') ? storeImage($webSetting->logo_light, $request->logo_light) : $webSetting->logo_light;
        $favicon = $request->hasFile('favicon') ? storeImage($webSetting->favicon, $request->favicon) : $webSetting->favicon;

        // Update the web settings fields
        $isUpdated = $webSetting->update([
            'logo'                     => $logo,
            'logo_light'               => $logo_light,
            'favicon'               => $favicon,
            'meta_description'         => $request->meta_description,
            'is_footer_description'    => $request->boolean('is_footer_description'),
            'footer_description'       => $request->footer_description,
            'is_facebook'              => $request->boolean('is_facebook'),
            'facebook_url'             => $request->facebook_url,
            'is_twitter'               => $request->boolean('is_twitter'),
            'twitter_url'              => $request->twitter_url,
            'is_linkedin'              => $request->boolean('is_linkedin'),
            'linkedin_url'             => $request->linkedin_url,
            'is_youtube'               => $request->boolean('is_youtube'),
            'youtube_url'              => $request->youtube_url,
            'copyright_text'           => $request->copyright,
        ]);

        // Notify the user whether the update was successful or failed
        $isUpdated
        ? connectify('success', __('dashboard/popup-messages.web-setting.settings_updated_title'), __('dashboard/popup-messages.web-setting.settings_updated_message'))
        : connectify('error', __('dashboard/popup-messages.web-setting.update_failed_title'), __('dashboard/popup-messages.web-setting.update_failed_message'));
    }
}
