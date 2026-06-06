@extends('Web.layout')
@section('title', __('web/pages.user-settings.page_title') . ' | ' . config('app.name'))
@section('description', __('web/pages.user-settings.page_description'))
@section('author', auth()->user()->name)

@section('og-title', __('web/pages.user-settings.og_title'))
@section('og-description', __('web/pages.user-settings.og_description', ['app_name' => config('app.name')]))
@section('og-image', auth()->user()->image ? asset('storage/users/' . auth()->user()->image) : asset('assets/images/default-settings.png'))
@section('og-type', 'website')

@section('twitter-title', __('web/pages.user-settings.og_title'))
@section('twitter-description', __('web/pages.user-settings.og_description', ['app_name' => config('app.name')]))
@section('twitter-image', auth()->user()->image ? asset('storage/users/' . auth()->user()->image) : asset('assets/images/default-settings.png'))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- =======================Main contain START -->
        <section class="py-4">
            <div class="container">
                <div class="row g-4">
                    <!-- Left sidebar START -->
                    <div class="col-lg-7 col-xxl-8">
                        <!-- Profile START -->
                        <div class="card border mb-4">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">{{ __('web/pages.user-settings.profile') }}</h5>
                            </div>
                            <div class="card-body">
                                <form id="userProfileForm" enctype="multipart/form-data" action="javascript:void(0)">
                                    <!-- Profile picture -->
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('web/pages.user-settings.profile_picture') }}</label>
                                        <input type="file" name="avatar" id="profileInput" class="d-none"
                                            accept="image/*">
                                        <input type="hidden" name="has_delete_avatar" value="{{ false }}">

                                        <!-- Avatar upload START -->
                                        <div class="d-flex align-items-center">
                                            <div class="position-relative me-3">
                                                <!-- Avatar edit -->
                                                <div class="position-absolute top-0 end-0 z-index-9">
                                                    <button type="button" id="editBtn"
                                                        class="btn btn-sm btn-light btn-round mb-0 mt-n1 me-n1">
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                </div>
                                                <!-- Avatar preview -->
                                                <div class="avatar avatar-xl">
                                                    <img id="profilePreview"
                                                        class="avatar-img rounded-circle border border-white border-3 shadow"
                                                        referrerpolicy="no-referrer" src="{{ avatar_url($user, 'web') }}"
                                                        alt="">
                                                </div>
                                            </div>

                                            <!-- Avatar remove button -->
                                            <div class="avatar-remove">
                                                <button type="button" id="deleteBtn"
                                                    class="btn btn-light d-none">{{ __('web/pages.user-settings.delete') }}</button>
                                            </div>
                                        </div>
                                        <!-- Avatar upload END -->
                                        <div class="w-100 reset-ms">
                                            <div id="avatar_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Full name -->
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('web/pages.user-settings.full_name') }}</label>
                                        <div class="input-group">
                                            <input type="text" name="f_name" class="form-control"
                                                value="{{ $user->f_name }}" placeholder="{{ __('web/pages.user-settings.first_name') }}">
                                            <input type="text" name="l_name" class="form-control"
                                                value="{{ $user->l_name }}" placeholder="{{ __('web/pages.user-settings.last_name') }}">
                                        </div>
                                        <div class="d-flex">
                                            <div class="w-100 reset-ms">
                                                <div id="f_name_error"
                                                    class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                    role="alert">
                                                </div>
                                            </div>
                                            <div class="w-100 reset-ms">
                                                <div id="l_name_error"
                                                    class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                    role="alert">
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Description -->
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('web/pages.user-settings.description') }}</label>
                                        <textarea class="form-control" rows="3" name="personal_info">{{ $user->profile->personal_info }}</textarea>
                                        <div class="w-100 reset-ms">
                                            <div id="personal_info_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                        <div class="form-text">{{ __('web/pages.user-settings.brief_description') }}</div>
                                    </div>

                                    <!-- Gender -->
                                    <div class="mb-3 position-relative">
                                        <p>{{ __('web/pages.user-settings.gender') }}</p>
                                        <div class="form-check">
                                            <input name="gender" @checked($user->profile->gender == 'male') class="form-check-input"
                                                type="radio" id="flexRadioDefault1" value=1>
                                            <label class="form-check-label" for="flexRadioDefault1">
                                                {{ __('web/pages.user-settings.male') }}
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input name="gender" @checked($user->profile->gender == 'female') class="form-check-input"
                                                type="radio" id="flexRadioDefault2" value=0>
                                            <label class="form-check-label" for="flexRadioDefault2">
                                                {{ __('web/pages.user-settings.female') }}
                                            </label>
                                        </div>
                                    </div>
                                    <!-- Save button -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button class="btn btn-primary" type="submit" id="profileBtnSubmit">{{ __('web/pages.user-settings.save_changes') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- Profile END -->

                        <!-- Personal information START -->
                        <div class="card border mb-4">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">{{ __('web/pages.user-settings.personal_information') }}</h5>
                            </div>
                            <div class="card-body">
                                <form id="userPersonalInfo">
                                    <!-- Address -->
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('web/pages.user-settings.address') }}</label>
                                        <input class="form-control" type="text" name="address"
                                            value="{{ $user->profile->address }}">
                                        <div class="w-100 reset-ms">
                                            <div id="address_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- State -->
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('web/pages.user-settings.state') }}</label>
                                        <input class="form-control" type="text" name="state"
                                            value="{{ $user->profile->state }}">
                                        <div class="w-100 reset-ms">
                                            <div id="state_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Save button -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" id="personalInfoBtnSubmit" class="btn btn-primary">{{ __('web/pages.user-settings.save_changes') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- Personal information END -->

                        <!-- Social links START -->
                        <div class="card border mb-4">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0"> {{ __('web/pages.user-settings.social_links') }}</h5>
                            </div>
                            <div class="card-body">
                                <form id="userSocialLinkes">
                                    <!-- Facebook -->
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('web/pages.user-settings.facebook') }}</label>
                                        <input class="form-control" type="text" name="facebook_url"
                                            value="{{ $user->profile->facebook_url }}">
                                        <div class="w-100 reset-ms">
                                            <div id="facebook_url_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- linkedin -->
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('web/pages.user-settings.linkedin') }}</label>
                                        <input class="form-control" type="text" name="linkedin_url"
                                            value="{{ $user->profile->linkedin_url }}">
                                        <div class="w-100 reset-ms">
                                            <div id="linkedin_url_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Twitter -->
                                    <div class="mb-3">
                                        <label class="form-label">{{ __('web/pages.user-settings.twitter') }}</label>
                                        <input class="form-control" type="text" name="twitter_url"
                                            value="{{ $user->profile->twitter_url }}">
                                        <div class="w-100 reset-ms">
                                            <div id="twitter_url_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Save button -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" id="socialLinksBtnSubmit" class="btn btn-primary">{{ __('web/pages.user-settings.save_changes') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- Social links END -->

                        <!-- Update password START -->
                        <div class="card border  mb-4">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">{{ __('web/pages.user-settings.update_password') }}</h5>
                            </div>
                            <div class="card-body" id="password_container">
                                <form id="userUpdatePassword">
                                    <div class="{{ $user->password != null ? 'd-none' : '' }}">
                                        <input type="hidden" name="social_id" value="{{ $user->social_id }}">
                                        <input type="checkbox" name="password_is_null" @checked($user->password == null)
                                            class="d-none">
                                    </div>
                                    <!-- Password + Toggle -->
                                    <div
                                        class="mb-3 position-relative current_password_containter {{ $user->password == null ? 'd-none' : '' }}">
                                        <label class="form-label" for="currentPassword">{{ __('web/pages.user-settings.current_password') }}</label>
                                        <div class="input-group show_pass_container">
                                            <input type="password" name="current_password"
                                                class="form-control passwordInput" id="currentPassword"
                                                placeholder="{{ __('web/pages.user-settings.your_current_password') }}">
                                            <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                        </div>
                                        <div class="w-100 reset-ms">
                                            <div id="current_password_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- New password -->
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="newPassword">{{ __('web/pages.user-settings.new_password') }}</label>
                                        <div class="input-group show_pass_container">
                                            <input type="password" name="password" class="form-control passwordInput"
                                                id="newPassword" placeholder="{{ __('web/pages.user-settings.new_password') }}">
                                            <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                        </div>
                                        <div class="w-100 reset-ms">
                                            <div id="password_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Confirm password -->
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="confirmPassword">{{ __('web/pages.user-settings.confirm_new_password') }}</label>
                                        <div class="input-group show_pass_container">
                                            <input type="password" name="password_confirmation"
                                                class="form-control passwordInput" id="confirmPassword"
                                                placeholder="{{ __('web/pages.user-settings.confirm_the_password') }}">
                                            <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                        </div>
                                        <div class="w-100 reset-ms">
                                            <div id="password_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" id="updatePasswordBtnSubmit"
                                            class="btn btn-primary">{{ __('web/pages.user-settings.change_password') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- Update password END -->

                        <!-- Change email START -->
                        <div class="card border">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">{{ __('web/pages.user-settings.change_email') }}</h5>
                            </div>
                            <div class="card-body">
                                <form id="userChangeEmail">
                                    <!-- New Email -->
                                    <div class="mb-3 position-relative">
                                        <label for="newEmail" class="form-label">{{ __('web/pages.user-settings.new_email') }}</label>
                                        <input type="text" class="form-control" name="new_email" id="newEmail"
                                            placeholder="{{ __('web/pages.user-settings.email_placeholder') }}" value="{{ $user->email ?? null }}">
                                        <div class="w-100 reset-ms">
                                            <div id="new_email_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>
                                    <!-- Password + Toggle -->
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="password">{{ __('web/pages.user-settings.password') }}</label>
                                        <div class="input-group show_pass_container">
                                            <input type="password" name="your_password"
                                                class="form-control passwordInput" id="password"
                                                placeholder="{{ __('web/pages.user-settings.your_password') }}">
                                            <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                        </div>
                                        <div class="w-100 reset-ms">
                                            <div id="your_password_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                        @if ($user->password == null)
                                            <div class="w-100 reset-ms create_password_ms">
                                                <p class="alert p-0 px-1 ms_input_validate text-warning" role="alert">
                                                    {{ __('web/pages.user-settings.create_password_warning') }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>

                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" id="changeEmailBtnSubmit" class="btn btn-primary">{{ __('web/pages.user-settings.change_email') }}</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- Change email END -->
                    </div>
                    <!-- Left sidebar END -->

                    <!-- Right sidebar START -->
                    <div class="col-lg-5 col-xxl-4">

                        <!-- Privacy Settings START -->
                        <div class="card border mb-4">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">{{ __('web/pages.user-settings.privacy_settings') }}</h5>
                            </div>
                            <!-- Card body START -->
                            <div class="card-body">
                                <p>{{ __('web/pages.user-settings.privacy_desc') }}</p>
                                <form action="#">

                                    <div class="form-check form-switch form-check-md mb-3">
                                        <input class="form-check-input checkboxSetting" type="checkbox" id="emailLogin"
                                            value="0" @checked($user->setting->email_login_notification)>
                                        <label class="form-check-label" for="emailLogin">{{ __('web/pages.user-settings.email_login_notification') }}</label>
                                    </div>
                                    <div class="form-check form-switch form-check-md mb-3">
                                        <input class="form-check-input checkboxSetting" @disabled($user->email == null) type="checkbox"
                                            id="subscribeToNewsletter" value="{{ $user->email }}"
                                            @checked($isSubscribed)>
                                        <label class="form-check-label" for="subscribeToNewsletter">{{ __('web/pages.user-settings.subscribe_newsletter') }}</label>
                                    </div>
                                    <div class="form-check form-switch form-check-md mb-3">
                                        <input class="form-check-input checkboxSetting" type="checkbox" id="seeMyLikes"
                                            value="2" @checked($user->setting->show_likes)>
                                        <label class="form-check-label" for="seeMyLikes">{{ __('web/pages.user-settings.allow_see_likes') }}</label>
                                    </div>
                                    <div class="form-check form-switch form-check-md mb-3">
                                        <input class="form-check-input checkboxSetting" type="checkbox" id="seeMyShared"
                                            value="3" @checked($user->setting->show_shared)>
                                        <label class="form-check-label" for="seeMyShared">{{ __('web/pages.user-settings.allow_see_shared') }}</label>
                                    </div>
                                    <div class="form-check form-switch form-check-md mb-3">
                                        <input class="form-check-input checkboxSetting" type="checkbox" id="seeMySaved"
                                            value="4" @checked($user->setting->show_saved)>
                                        <label class="form-check-label" for="seeMySaved">{{ __('web/pages.user-settings.allow_see_saved') }}</label>
                                    </div>
                                    <div class="form-check form-switch form-check-md mb-3">
                                        <input class="form-check-input checkboxSetting" type="checkbox" id="showEmail"
                                            value="5" @checked($user->setting->show_email_in_profile)>
                                        <label class="form-check-label" for="showEmail">{{ __('web/pages.user-settings.show_email') }}</label>
                                    </div>
                                </form>
                            </div>
                            <!-- Card body END -->
                        </div>
                    </div>
                    <!-- Setting START -->
                </div>
            </div>
            </div>
        </section>
        <!-- ======================= Main contain END -->
    </main>
    @include('notify::components.notify')
    <meta name="default-image"
        content="{{ asset('assets/images/avatar/default/' . ($user->profile->gender == 'male' ? 'male.jpg' : ($user->profile->gender == 'female' ? 'female.jpg' : 'default-avatar.png'))) }}">
    <meta name="default-avatar-male" content="{{ asset('assets/images/avatar/default/male.jpg') }}">
    <meta name="default-avatar-female" content="{{ asset('assets/images/avatar/default/female.jpg') }}">
    <meta name="user_setting_update" content="{{ route('user.setting.update') }}">
    <meta name="subscription-store" content="{{ route('subscription.store') }}">
    <meta name="subscription-destroy" content="{{ route('subscription.destroy') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- **************** MAIN CONTENT END **************** -->
@endsection
@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
<script src="{{ asset('assets/js/laravel-notify-ajax.js') }}"></script>
<script src="{{ asset('assets/js/user-settings.js') }}"></script>
@endsection