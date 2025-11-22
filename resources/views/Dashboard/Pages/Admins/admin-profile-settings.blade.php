@extends('Dashboard.layout')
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
					<img class="rounded-circle border border-white border-3 shadow"
                        @if ($admin->profile->avatar != null)
                        src="{{ asset('storage/dashboard/assets/images/avatar/' . $admin->profile->avatar) }}" 
                        @else
                        src="{{ asset('assets/images/avatar/default/' . ($admin->profile->gender == 'male' ? 'male.jpg' : ($admin->profile->gender == 'female' ? 'female.jpg' : 'default-avatar.png'))) }}"
                        @endif
                    alt="avatar">
					</div>
				</div>
				<!-- Profile info -->
				<div class="col-sm-12 col-md text-center text-md-start d-md-flex justify-content-between align-items-center">
					<div>
					<h4 class="my-1">{{ $admin->f_name." ".$admin->l_name }} <i class="bi bi-patch-check-fill text-info small"></i></h4>
					<ul class="list-inline">
						<li class="list-inline-item"><i class="bi bi-person-fill me-1"></i> {{ ucfirst($admin->role) }}{{ $admin->role == 'owner'?" of the Back Tales blog":($admin->role == 'admin' || $admin->role == 'writer'? " at the Back Tales blog" : " in progress") }}</li>
						@if ($admin->profile->state)
							<li class="list-inline-item"><i class="bi bi-geo-alt me-1"></i> {{ ucfirst($admin->profile->state) }}</li>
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
				<h5 class="card-header-title mb-0">Profile</h5>
			</div>
			<div class="card-body">
				<form method="POST" enctype="multipart/form-data" id="profileForm" action="javascript:void(0)">
                    <!-- Profile picture -->
                    <div class="mb-3">
                        <label class="form-label">Profile picture</label>
                        <input type="file" name="image" id="profileInput" class="d-none" accept="image/*">
                        <input type="text" name="has_delete_image" value="{{ false }}" class="d-none" accept="image/*">

                        <!-- Avatar upload START -->
                        <div class="d-flex align-items-center">
                        <div class="position-relative me-3">
                            <!-- Avatar edit -->
                            <div class="position-absolute top-0 end-0 z-index-9">
                            <button type="button" id="editBtn" class="btn btn-sm btn-light btn-round mb-0 mt-n1 me-n1">
                                <i class="bi bi-pencil"></i>
                            </button>
                            </div>
                            <!-- Avatar preview -->
                            <div class="avatar avatar-xl avatar-img">
                            <img id="profilePreview" class="avatar-img rounded-circle border border-white border-3 shadow"
                                @if ($admin->profile->avatar != null)
								src="{{ asset('storage/dashboard/assets/images/avatar/' . $admin->profile->avatar) }}" 
								@else
								src="{{ asset('assets/images/avatar/default/' . ($admin->profile->gender == 'male' ? 'male.jpg' : ($admin->profile->gender == 'female' ? 'female.jpg' : 'default-avatar.png'))) }}"
								@endif
                            alt="avatar">
                            </div>
                        </div>

                        <!-- Avatar remove button -->
                        <div class="avatar-remove">
                            <button type="button" id="deleteBtn" class="btn btn-light d-none">Delete</button>
                        </div>
					</div>
					<div class="w-100 reset-ms">
							<div id="image_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
								
							</div>
					</div>
                        <!-- Avatar upload END -->
                    </div>
                    <!-- Full name -->
                    <div class="mb-3">
                        <label class="form-label">Full name</label>
                        <div class="input-group">
                        <input type="text" name="f_name" class="form-control" value="{{ $admin->f_name }}" placeholder="First name">
                        <input type="text" name="l_name" class="form-control" value="{{ $admin->l_name }}" placeholder="Last name">
                        </div>
                        <div class="d-flex">
							<div class="w-100 reset-ms">
								<div id="f_name_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
								</div>
							</div>
							<div class="w-100 reset-ms">
								<div id="l_name_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
								</div>
							</div>
                        </div>
                    </div>
                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="personal_info" class="form-control" rows="3">{{ $admin->profile->personal_info }}</textarea>
						<div class="w-100 reset-ms">
								<div id="personal_info_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
								</div>
						</div>
                        <div class="form-text">Brief description for your profile.</div> 
                    </div>
					<!-- gender -->
                    <div class="mb-3 position-relative">
                      <p>Gender</p>
                      <div class="form-check">
                        <input name="gender" @checked($admin->profile->gender == 'male' ) class="form-check-input" type="radio" id="flexRadioDefault1" value=1>
                        <label class="form-check-label" for="flexRadioDefault1">
                          Male
                        </label>
                      </div>
                      <div class="form-check">
                        <input name="gender"  @checked($admin->profile->gender == 'female' ) class="form-check-input" type="radio" id="flexRadioDefault2" value=0>
                        <label class="form-check-label" for="flexRadioDefault2">
                          Female
                        </label>
                      </div>
                    </div>
                    <!-- Save button -->
                    <div class="d-flex justify-content-end mt-4">
                        <button type="submit" id="profileBtnSubmit" disabled class="btn btn-primary">Save changes</button>
                    </div>
				</form>
			</div>
			</div>
			<!-- Profile END -->

			<!-- Personal information START -->
			<div class="card border mb-4">
			<div class="card-header border-bottom p-3">
				<h5 class="card-header-title mb-0">Personal information</h5>
			</div>
			<div class="card-body">
				<form id="personalInfoForm" method="POST" action="javascript:void(0)">
				<!-- Email -->
				<div class="mb-3">
					<label class="form-label">Email</label>
					<input class="form-control" disabled name="email" text="email" value="{{ $admin->email }}">
					<div class="w-100 reset-ms">
						<div id="email_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
							
						</div>
					</div>
				</div>
				<!-- Address -->
				<div class="mb-3">
					<label class="form-label">Address</label>
					<input class="form-control" type="text" name="address" value="{{ $admin->profile->address }}">
					<div class="w-100 reset-ms">
						<div id="address_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
							
						</div>
					</div>
				</div>
				<!-- State -->
				<div class="mb-3">
					<label class="form-label">State</label>
					<input class="form-control" type="text" name="state" value="{{ $admin->profile->state }}">
					<div class="w-100 reset-ms">
						<div id="state_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
							
						</div>
					</div>
				</div>
				<!-- Save button -->
				<div class="d-flex justify-content-end mt-4">
					<button type="submit" id="personalInfoBtnSubmit" disabled class="btn btn-primary">Save changes</button>
				</div>
				</form>
			</div>
			</div>
			<!-- Personal information END -->

			<!-- Social links START -->
			<div class="card border mb-4">
			<div class="card-header border-bottom p-3">
				<h5 class="card-header-title mb-0"> Social links</h5>
			</div>
			<div class="card-body">
				<form id="socialLinksForm" method="POST" action="javascript:void(0)">
				<!-- Facebook -->
				<div class="mb-3">
					<label class="form-label">Facebook</label>
					<input class="form-control" name="facebook_url" type="text" value="{{ $admin->profile->facebook_url }}">
					<div class="w-100 reset-ms">
						<div id="facebook_url_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
							
						</div>
					</div>
				</div>
				<!-- linkedin -->
				<div class="mb-3">
					<label class="form-label">linkedin</label>
					<input class="form-control" name="linkedin_url" type="text" value="{{ $admin->profile->linkedin_url }}">
					<div class="w-100 reset-ms">
						<div id="linkedin_url_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
							
						</div>
					</div>
				</div>
				<!-- Twitter -->
				<div class="mb-3">
					<label class="form-label">Twitter</label>
					<input class="form-control" name="twitter_url" type="text" value="{{ $admin->profile->twitter_url }}">
					<div class="w-100 reset-ms">
						<div id="twitter_url_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
							
						</div>
					</div>
				</div>
				<!-- Save button -->
				<div class="d-flex justify-content-end mt-4">
					<button type="submit" disabled id="socialLinksBtnSubmit" class="btn btn-primary">Save changes</button>
				</div>
				</form>
			</div>
			</div>
			<!-- Social links END -->

			<!-- Update password START -->
			<div class="card border">
			<div class="card-header border-bottom p-3">
				<h5 class="card-header-title mb-0">Update password</h5>
			</div>
			<div class="card-body">
				<form id="updatePasswordForm" method="POST" action="javascript:void(0)">

				<!-- Password + Toggle -->
				<div class="mb-3 position-relative">
					<label class="form-label" for="currentPassword">Current password</label>
					<div class="input-group show_pass_container" >
					<input type="password" class="form-control" name="current_password" id="currentPassword" placeholder="Your current password" >
					<i  class="bi bi-eye btn_show_pass toggle-password"  tabindex="-1"></i>
					</div>
					<div class="w-100 reset-ms">
						<div id="current_password_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
						</div>
					</div>
				</div>
				<!-- New password -->
				<div class="mb-3 position-relative">
					<label class="form-label" for="newPassword">New password</label>
					<div class="input-group show_pass_container" >
					<input type="password" class="form-control" name="password" id="newPassword" placeholder="New password" >
					<i  class="bi bi-eye btn_show_pass toggle-password"  tabindex="-1"></i>
					</div>
					<div class="w-100 reset-ms">
						<div id="password_error" class="alert error-ms d-none alert-danger p-0 px-1 ms_input_validate" role="alert">
						</div>
					</div>
				</div>
				<!-- New password -->
				<div class="mb-3 position-relative">
					<label class="form-label" for="confirmPassword">Confirm new password</label>
					<div class="input-group show_pass_container" >
					<input type="password" class="form-control" name="password_confirmation" id="confirmPassword" placeholder="Confirm the password" >
					<i  class="bi bi-eye btn_show_pass toggle-password"  tabindex="-1"></i>
					</div>
				</div>
				<div class="d-flex justify-content-end mt-4">
					<button type="submit" disabled id="updatePasswordBtnSubmit" class="btn btn-primary">Change password</button>
				</div>
				</form>
			</div>
			</div>
		</div>
		<!-- Left sidebar END -->

		<!-- Right sidebar START -->
		<div class="col-lg-5 col-xxl-4">

			<!-- Notifications START -->
			<div class="card border mb-4">
			<div class="card-header border-bottom p-3">
				<h5 class="card-header-title mb-0">Notifications</h5>
			</div>
			<!-- Card body START -->
			<div class="card-body">
				<p>Choose type of notifications you want to receive</p>				
				<div class="form-check form-switch form-check-md mb-3">
					<input class="form-check-input setting-tap" @checked($admin->setting->daily_activity) name="daily_activity" type="checkbox" id="dailyActivity">
					<label class="form-check-label" for="dailyActivity">Daily Activity Summary</label>
				</div>
				<div class="form-check form-switch form-check-md mb-3">
					<input class="form-check-input setting-tap" @checked($admin->setting->weekly_report) name="weekly_report" type="checkbox" id="weeklyReport">
					<label class="form-check-label" for="weeklyReport">Weekly report</label>
				</div>
				<div class="form-check form-switch form-check-md mb-3">
					<input class="form-check-input setting-tap" @checked($admin->setting->password_change) name="password_change" type="checkbox" id="passwordChange" >
					<label class="form-check-label" for="passwordChange">Password change alert</label>
				</div>
				<div class="form-check form-switch form-check-md mb-3">
					<input class="form-check-input setting-tap" @checked($admin->setting->failed_login) name="failed_login" type="checkbox" id="failedLogin" >
					<label class="form-check-label" for="failedLogin">Failed login attempts</label>
				</div>
				<div class="form-check form-switch form-check-md mb-3">
					<input class="form-check-input setting-tap" @checked($admin->setting->login_alert) name="login_alert" type="checkbox" id="loginAlert">
					<label class="form-check-label" for="loginAlert">Login alert</label>
				</div>
			</div>
			<!-- Card body END -->
			</div>
			<!-- Notifications START -->

			<p><i class="bi bi-info-circle me-2"></i>This account was created on Jan 15, 2018</p>

			<!-- Setting START -->
			<div class="card border mb-4">
			<div class="card-header border-bottom p-3">
				<h5 class="card-header-title mb-0">Setting</h5>
			</div>
			<!-- Card body START -->
			<div class="card-body">
				<p>Choose type of Settings you want to receive</p>

				<div class="form-check form-switch form-check-md mb-3">
					<input class="form-check-input setting-tap" @checked($admin->setting->show_email) name="show_email" type="checkbox" id="showEmail">
					<label class="form-check-label" for="showEmail">Show email in profile</label>
				</div>
				<div class="form-check form-switch form-check-md mb-3">
					<input class="form-check-input setting-tap" @checked($admin->setting->show_followers_count) name="show_followers_count" type="checkbox" id="showFollowers">
					<label class="form-check-label" for="showFollowers">Show the number of followers on the profile</label>
				</div>
				<div class="form-check form-switch form-check-md mb-3">
					<input class="form-check-input setting-tap" @checked($admin->setting->show_articals_count) name="show_articals_count" type="checkbox" id="showTheNumberArticales" >
					<label class="form-check-label" for="showTheNumberArticales">Show the number of articles you have written</label>
				</div>
			</div>
			<!-- Card body END -->
			</div>
			<!-- Setting START -->
		</div>
		</div>
		</div>
	</section>
	<!-- ======================= Main contain END -->

    @include('notify::components.notify')
    <meta name="default-image" content="{{ asset('assets/images/avatar/default/' . ($admin->profile->gender == 'male' ? 'male.jpg' : ($admin->profile->gender == 'female' ? 'female.jpg' : 'default-avatar.png'))) }}">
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

