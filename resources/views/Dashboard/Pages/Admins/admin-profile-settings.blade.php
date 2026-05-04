@extends('Dashboard.layout')
@section('title', 'Admin Settings | Dashboard')
@section('description', 'Configure administrative preferences, system parameters, and high-level dashboard configurations.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- =======================Main contain START -->
        <section class="py-4">
            <div class="container">

                <div class="row g-4">
                    <!-- Profile cover and info START -->
                    <div class="col-12 avatar-container" id="profile-card">
                        <div class="card mb-4 position-relative z-index-9">
                            <div class="card-body mt-4 pt-3 pb-0">
                                <div class="row d-flex justify-content-between">
                                    <!-- Avatar -->
                                    <div class="col-sm-12 col-md-auto text-center text-md-start">
                                        <div class="avatar avatar-xxl mt-n5">
                                            <img referrerpolicy="no-referrer" src="{{ avatar_url($admin, 'dashboard') }}"
                                                class="rounded-circle border border-white border-3 shadow" alt="avatar">
                                        </div>
                                    </div>
                                    <!-- Profile info -->
                                    <div
                                        class="col-sm-12 col-md text-center text-md-start d-md-flex justify-content-between align-items-center">
                                        <div>
                                            <h4 class="my-1">{{ $admin->f_name . ' ' . $admin->l_name }} <i
                                                    class="bi bi-patch-check-fill text-info small"></i></h4>
                                            <ul class="list-inline">
                                                <li class="list-inline-item"><i class="bi bi-person-fill me-1"></i>
                                                    {{ __('dashboard/admins.admin-roles.' . $admin->role) }}{{ $admin->role == 'owner' ? __('dashboard/admins.admin-roles.owner-title') : ($admin->role == 'admin' || $admin->role == 'writer' ? __('dashboard/admins.admin-roles.admin-writer-title') : __('dashboard/admins.admin-roles.request-title')) }}
                                                </li>
                                                @if ($admin->profile->state)
                                                    <li class="list-inline-item"><i class="bi bi-geo-alt me-1"></i>
                                                        {{ ucfirst($admin->profile->state) }}</li>
                                                @endif
                                            </ul>
                                            <p class="m-0"></p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- Profile info END -->
                </div>

                <div class="row g-4">
                    <!-- Left sidebar START -->
                    <div class="col-lg-7 col-xxl-8">
                        <!-- Profile START -->
                        <div class="card border mb-4">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">
                                    {{ __('dashboard/admins.admin-profile-settings.profile_title') }}
                                </h5>
                            </div>
                            <div class="card-body">
                                <form method="POST" enctype="multipart/form-data" id="profileForm"
                                    action="javascript:void(0)">

                                    <!-- Profile picture -->
                                    <div class="mb-3">
                                        <label class="form-label">
                                            {{ __('dashboard/admins.admin-profile-settings.profile_picture') }}
                                        </label>
                                        <input type="file" name="image" id="profileInput" class="d-none"
                                            accept="image/*">
                                        <input type="text" name="has_delete_image" value="{{ false }}"
                                            class="d-none" accept="image/*">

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
                                                <div class="avatar avatar-xl avatar-img">
                                                    <img referrerpolicy="no-referrer"
                                                        src="{{ avatar_url($admin, 'dashboard') }}"
                                                        class="avatar-img rounded-circle border border-white border-3 shadow"
                                                        id="profilePreview"
                                                        alt="{{ __('dashboard/admins.admin-profile-settings.avatar_alt') }}">
                                                </div>
                                            </div>

                                            <!-- Avatar remove button -->
                                            <div class="avatar-remove">
                                                <button type="button" id="deleteBtn" class="btn btn-light d-none">
                                                    {{ __('dashboard/admins.admin-profile-settings.delete_avatar') }}
                                                </button>
                                            </div>
                                        </div>

                                        <div class="w-100 reset-ms">
                                            <div id="image_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Full name -->
                                    <div class="mb-3">
                                        <label
                                            class="form-label">{{ __('dashboard/admins.admin-profile-settings.full_name') }}</label>
                                        <div class="input-group">
                                            <input type="text" name="f_name" class="form-control"
                                                value="{{ $admin->f_name }}"
                                                placeholder="{{ __('dashboard/admins.admin-profile-settings.first_name') }}">
                                            <input type="text" name="l_name" class="form-control"
                                                value="{{ $admin->l_name }}"
                                                placeholder="{{ __('dashboard/admins.admin-profile-settings.last_name') }}">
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
                                        <label
                                            class="form-label">{{ __('dashboard/admins.admin-profile-settings.description') }}</label>
                                        <textarea name="personal_info" class="form-control" rows="3">{{ $admin->profile->personal_info }}</textarea>
                                        <div class="w-100 reset-ms">
                                            <div id="personal_info_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                        <div class="form-text">
                                            {{ __('dashboard/admins.admin-profile-settings.description_hint') }}</div>
                                    </div>

                                    <!-- Gender -->
                                    <div class="mb-3 position-relative">
                                        <p>{{ __('dashboard/admins.admin-profile-settings.gender') }}</p>
                                        <div class="form-check">
                                            <input name="gender" @checked($admin->profile->gender == 'male') class="form-check-input"
                                                type="radio" id="flexRadioDefault1" value=1>
                                            <label class="form-check-label" for="flexRadioDefault1">
                                                {{ __('dashboard/admins.admin-profile-settings.male') }}
                                            </label>
                                        </div>
                                        <div class="form-check">
                                            <input name="gender" @checked($admin->profile->gender == 'female') class="form-check-input"
                                                type="radio" id="flexRadioDefault2" value=0>
                                            <label class="form-check-label" for="flexRadioDefault2">
                                                {{ __('dashboard/admins.admin-profile-settings.female') }}
                                            </label>
                                        </div>
                                    </div>

                                    <!-- Save button -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" id="profileBtnSubmit" disabled class="btn btn-primary">
                                            {{ __('dashboard/buttons.save_changes') }}
                                        </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <!-- Profile END -->


                        <!-- Personal information START -->
                        <div class="card border mb-4">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">
                                    {{ __('dashboard/admins.admin-profile-settings.personal_info_title') }}
                                </h5>
                            </div>
                            <div class="card-body">
                                <form id="personalInfoForm" method="POST" action="javascript:void(0)">

                                    <!-- Email -->
                                    <div class="mb-3">
                                        <label
                                            class="form-label">{{ __('dashboard/admins.admin-profile-settings.email') }}</label>
                                        <input class="form-control" disabled name="email" text="email"
                                            value="{{ $admin->email }}">
                                        <div class="w-100 reset-ms">
                                            <div id="email_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Address -->
                                    <div class="mb-3">
                                        <label
                                            class="form-label">{{ __('dashboard/admins.admin-profile-settings.address') }}</label>
                                        <input class="form-control" type="text" name="address"
                                            value="{{ $admin->profile->address }}">
                                        <div class="w-100 reset-ms">
                                            <div id="address_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- State -->
                                    <div class="mb-3">
                                        <label
                                            class="form-label">{{ __('dashboard/admins.admin-profile-settings.state') }}</label>
                                        <input class="form-control" type="text" name="state"
                                            value="{{ $admin->profile->state }}">
                                        <div class="w-100 reset-ms">
                                            <div id="state_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Save button -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" id="personalInfoBtnSubmit" disabled
                                            class="btn btn-primary">
                                            {{ __('dashboard/buttons.save_changes') }}
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                        <!-- Personal information END -->

                        <!-- Social links START -->
                        <div class="card border mb-4">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">
                                    {{ __('dashboard/admins.admin-profile-settings.social_links_title') }}
                                </h5>
                            </div>
                            <div class="card-body">
                                <form id="socialLinksForm" method="POST" action="javascript:void(0)">

                                    <!-- Facebook -->
                                    <div class="mb-3">
                                        <label
                                            class="form-label">{{ __('dashboard/admins.admin-profile-settings.facebook') }}</label>
                                        <input class="form-control" name="facebook_url" type="text"
                                            value="{{ $admin->profile->facebook_url }}">
                                        <div class="w-100 reset-ms">
                                            <div id="facebook_url_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Linkedin -->
                                    <div class="mb-3">
                                        <label
                                            class="form-label">{{ __('dashboard/admins.admin-profile-settings.linkedin') }}</label>
                                        <input class="form-control" name="linkedin_url" type="text"
                                            value="{{ $admin->profile->linkedin_url }}">
                                        <div class="w-100 reset-ms">
                                            <div id="linkedin_url_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Twitter -->
                                    <div class="mb-3">
                                        <label
                                            class="form-label">{{ __('dashboard/admins.admin-profile-settings.twitter') }}</label>
                                        <input class="form-control" name="twitter_url" type="text"
                                            value="{{ $admin->profile->twitter_url }}">
                                        <div class="w-100 reset-ms">
                                            <div id="twitter_url_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Save button -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" disabled id="socialLinksBtnSubmit"
                                            class="btn btn-primary">
                                            {{ __('dashboard/buttons.save_changes') }}
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                        <!-- Social links END -->


                        <!-- Update password START -->
                        <div class="card border">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">
                                    {{ __('dashboard/admins.admin-profile-settings.update_password_title') }}
                                </h5>
                            </div>
                            <div class="card-body">
                                <form id="updatePasswordForm" method="POST" action="javascript:void(0)">

                                    <!-- Current Password -->
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="currentPassword">
                                            {{ __('dashboard/admins.admin-profile-settings.current_password') }}
                                        </label>
                                        <div class="input-group show_pass_container">
                                            <input type="password" class="form-control" name="current_password"
                                                id="currentPassword"
                                                placeholder="{{ __('dashboard/admins.admin-profile-settings.current_password_placeholder') }}">
                                            <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                        </div>
                                        <div class="w-100 reset-ms">
                                            <div id="current_password_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- New Password -->
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="newPassword">
                                            {{ __('dashboard/admins.admin-profile-settings.new_password') }}
                                        </label>
                                        <div class="input-group show_pass_container">
                                            <input type="password" class="form-control" name="password" id="newPassword"
                                                placeholder="{{ __('dashboard/admins.admin-profile-settings.new_password_placeholder') }}">
                                            <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                        </div>
                                        <div class="w-100 reset-ms">
                                            <div id="password_error"
                                                class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate"
                                                role="alert">
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Confirm New Password -->
                                    <div class="mb-3 position-relative">
                                        <label class="form-label" for="confirmPassword">
                                            {{ __('dashboard/admins.admin-profile-settings.confirm_password') }}
                                        </label>
                                        <div class="input-group show_pass_container">
                                            <input type="password" class="form-control" name="password_confirmation"
                                                id="confirmPassword"
                                                placeholder="{{ __('dashboard/admins.admin-profile-settings.confirm_password_placeholder') }}">
                                            <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                        </div>
                                    </div>

                                    <!-- Submit Button -->
                                    <div class="d-flex justify-content-end mt-4">
                                        <button type="submit" disabled id="updatePasswordBtnSubmit"
                                            class="btn btn-primary">
                                            {{ __('dashboard/buttons.change_password') }}
                                        </button>
                                    </div>

                                </form>
                            </div>
                        </div>
                        <!-- Update password END -->
                    </div>
                    <!-- Left sidebar END -->

                    <!-- Right sidebar START -->
                    <div class="col-lg-5 col-xxl-4">

                        <!-- Notifications START -->
                        <div class="card border mb-4">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">
                                    {{ __('dashboard/admins.admin-profile-settings.notifications_title') }}
                                </h5>
                            </div>
                            <!-- Card body START -->
                            <div class="card-body">
                                <p>{{ __('dashboard/admins.admin-profile-settings.notifications_description') }}</p>

                                <div class="form-check form-switch form-check-md mb-3">
                                    <input class="form-check-input setting-tap" @checked($admin->setting->daily_activity)
                                        name="daily_activity" type="checkbox" id="dailyActivity">
                                    <label class="form-check-label" for="dailyActivity">
                                        {{ __('dashboard/admins.admin-profile-settings.daily_activity') }}
                                    </label>
                                </div>

                                <div class="form-check form-switch form-check-md mb-3">
                                    <input class="form-check-input setting-tap" @checked($admin->setting->weekly_report)
                                        name="weekly_report" type="checkbox" id="weeklyReport">
                                    <label class="form-check-label" for="weeklyReport">
                                        {{ __('dashboard/admins.admin-profile-settings.weekly_report') }}
                                    </label>
                                </div>

                                <div class="form-check form-switch form-check-md mb-3">
                                    <input class="form-check-input setting-tap" @checked($admin->setting->password_change)
                                        name="password_change" type="checkbox" id="passwordChange">
                                    <label class="form-check-label" for="passwordChange">
                                        {{ __('dashboard/admins.admin-profile-settings.password_change_alert') }}
                                    </label>
                                </div>

                                <div class="form-check form-switch form-check-md mb-3">
                                    <input class="form-check-input setting-tap" @checked($admin->setting->failed_login)
                                        name="failed_login" type="checkbox" id="failedLogin">
                                    <label class="form-check-label" for="failedLogin">
                                        {{ __('dashboard/admins.admin-profile-settings.failed_login_attempts') }}
                                    </label>
                                </div>

                                <div class="form-check form-switch form-check-md mb-3">
                                    <input class="form-check-input setting-tap" @checked($admin->setting->login_alert)
                                        name="login_alert" type="checkbox" id="loginAlert">
                                    <label class="form-check-label" for="loginAlert">
                                        {{ __('dashboard/admins.admin-profile-settings.login_alert') }}
                                    </label>
                                </div>
                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- Notifications END -->

                        <p><i
                                class="bi bi-info-circle me-2"></i>{{ __('dashboard/admins.admin-profile-settings.account_created', ['date' => request()->is('en/dashboard/*') ? \Carbon\Carbon::parse($admin->profile->created_at)->format('d M Y') : \Carbon\Carbon::parse($admin->profile->created_at)->translatedFormat('d M Y')]) }}
                        </p>

                        <!-- Setting START -->
                        <div class="card border mb-4">
                            <div class="card-header border-bottom p-3">
                                <h5 class="card-header-title mb-0">
                                    {{ __('dashboard/admins.admin-profile-settings.settings_title') }}
                                </h5>
                            </div>
                            <!-- Card body START -->
                            <div class="card-body">
                                <p>{{ __('dashboard/admins.admin-profile-settings.settings_description') }}</p>

                                <div class="form-check form-switch form-check-md mb-3">
                                    <input class="form-check-input setting-tap" @checked($admin->setting->show_email)
                                        name="show_email" type="checkbox" id="showEmail">
                                    <label class="form-check-label" for="showEmail">
                                        {{ __('dashboard/admins.admin-profile-settings.show_email') }}
                                    </label>
                                </div>

                                <div class="form-check form-switch form-check-md mb-3">
                                    <input class="form-check-input setting-tap" @checked($admin->setting->show_followers_count)
                                        name="show_followers_count" type="checkbox" id="showFollowers">
                                    <label class="form-check-label" for="showFollowers">
                                        {{ __('dashboard/admins.admin-profile-settings.show_followers_count') }}
                                    </label>
                                </div>

                                <div class="form-check form-switch form-check-md mb-3">
                                    <input class="form-check-input setting-tap" @checked($admin->setting->show_articals_count)
                                        name="show_articals_count" type="checkbox" id="showTheNumberArticales">
                                    <label class="form-check-label" for="showTheNumberArticales">
                                        {{ __('dashboard/admins.admin-profile-settings.show_articles_count') }}
                                    </label>
                                </div>

                            </div>
                            <!-- Card body END -->
                        </div>
                        <!-- Setting END -->

                    </div>
                    <!-- Right sidebar END -->
                </div>
            </div>
        </section>
        <!-- ======================= Main contain END -->

        @include('notify::components.notify')
        <meta name="default-image"
            content="{{ asset('assets/images/avatar/default/' . ($admin->profile->gender == 'male' ? 'male.jpg' : ($admin->profile->gender == 'female' ? 'female.jpg' : 'default-avatar.png'))) }}">
        <meta name="update-profile-route" content="{{ route('admin.profile.settings.update') }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- =======================
            JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Vendors -->
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/overlay-scrollbar/js/OverlayScrollbars.min.js') }}"></script>

    <script src="{{ asset('assets/vendor/quill/js/quill.min.js') }}"></script>
    <script src="{{ asset('assets/js/profile-setting.js') }}"></script>
@endsection
