@extends('Dashboard.layout')
@section('title', 'Update Admin | Dashboard')
@section('description', 'Modify administrative account details, update permissions, and manage access credentials.')
@section('main')

    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Main contain START -->
        <div class="alert alert-danger d-none ownership-alert" role="alert">
            <p class="d-inline">{{ __('dashboard/admins.update-admin.ownership_alert', ['name' => $admin->f_name]) }}</p>
        </div>

        <section class="py-4">
            <div class="container">
                <div class="row pb-4">
                    <div class="col-12">
                        <!-- Title -->
                        <h1 class="mb-0 h2">{{ __('dashboard/admins.update-admin.title') }}</h1>
                    </div>
                </div>

                <div class="row">
                    <div class="col-12">
                        <!-- Card START -->
                        <div class="card border">
                            <div class="card-body">
                                <!-- Form START -->
                                <form id="post-form" action="{{ route('admin.update', $admin) }}" method="POST">
                                    @csrf
                                    @method('PUT')
                                    <div class="row">
                                        <!-- Full name -->
                                        <div class="mb-3">
                                            <div class="mb-3 position-relative d-flex w-100 gap-2">
                                                <div class="w-100">
                                                    <label
                                                        class="form-label">{{ __('dashboard/admins.admin-form.first_name') }}</label>
                                                    <input type="text" value="{{ old('f_name') ?? $admin->f_name }}"
                                                        name="f_name" class="form-control"
                                                        placeholder="{{ __('dashboard/admins.admin-form.first_name_placeholder') }}">
                                                    @error('f_name')
                                                        <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                            role="alert">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                                <div class="w-100">
                                                    <label
                                                        class="form-label">{{ __('dashboard/admins.admin-form.last_name') }}</label>
                                                    <input type="text" value="{{ old('l_name') ?? $admin->l_name }}"
                                                        name="l_name" class="form-control"
                                                        placeholder="{{ __('dashboard/admins.admin-form.last_name_placeholder') }}">
                                                    @error('l_name')
                                                        <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                            role="alert">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Email -->
                                        <div class="mb-3">
                                            <label class="form-label">{{ __('dashboard/admins.admin-form.email') }}</label>
                                            <input value="{{ old('email') ?? $admin->email }}" name="email"
                                                class="form-control" type="text"
                                                placeholder="{{ __('dashboard/admins.admin-form.email_placeholder') }}"
                                                @readonly(!auth()->guard('admin')->user()->can('owner.access'))>
                                            @error('email')
                                                <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <!-- Role -->
                                        @if (auth()->guard('admin')->user()->can('owner.access') && $admin->role != 'owner')
                                            <div class="mb-3 position-relative">
                                                <div class="mb-3">
                                                    <label
                                                        class="form-label">{{ __('dashboard/admins.admin-form.role') }}</label>
                                                    <select class="form-select roles" aria-label="Default select example"
                                                        name="role">
                                                        <option value="0" @selected(old('role', array_search($admin->role, config('admins.role'))) == 0)>
                                                            {{ __('dashboard/admins.admin-roles.writer') }}</option>
                                                        <option value="1" @selected(old('role', array_search($admin->role, config('admins.role'))) == 1)>
                                                            {{ __('dashboard/admins.admin-roles.admin') }}</option>
                                                        <option value="2" @selected(old('role', array_search($admin->role, config('admins.role'))) == 2)>
                                                            {{ __('dashboard/admins.admin-roles.owner') }}</option>
                                                    </select>
                                                    @error('role')
                                                        <div class="alert alert-danger p-0 px-1 ms_input_validate"
                                                            role="alert">
                                                            {{ $message }}
                                                        </div>
                                                    @enderror
                                                </div>
                                            </div>
                                        @endif
                                        @if (Auth::guard('admin')->user()->role != 'owner' || $admin->role == 'owner')
                                            <input type="hidden" name="role"
                                                value="{{ array_search($admin->role, config('admins.role')) }}">
                                        @endif

                                        <!-- gender -->
                                        <div class="mb-3 position-relative">
                                            <p>{{ __('dashboard/admins.admin-form.gender') }}</p>

                                            @php
                                                $genderIndex = array_search(
                                                    $admin->profile->gender ?? null,
                                                    config('admins.gender'),
                                                    true,
                                                );
                                                $selectedGender = old(
                                                    'gender',
                                                    $genderIndex !== false ? $genderIndex : null,
                                                );
                                            @endphp

                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="gender"
                                                    id="genderMale" value="1" @checked((string) $selectedGender === '1')>
                                                <label class="form-check-label"
                                                    for="genderMale">{{ __('dashboard/admins.admin-form.gender_male') }}</label>
                                            </div>
                                            <div class="form-check">
                                                <input class="form-check-input" type="radio" name="gender"
                                                    id="genderFemale" value="0" @checked((string) $selectedGender === '0')>
                                                <label class="form-check-label"
                                                    for="genderFemale">{{ __('dashboard/admins.admin-form.gender_female') }}</label>
                                            </div>
                                            @error('gender')
                                                <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <!-- Checkbox -->
                                        <div class="mb-3 position-relative">
                                            <input name="show_in_team" @checked(old('show_in_team', $admin->profile->show_in_team) == true) type="checkbox"
                                                class="form-check-input" id="exampleCheck1">
                                            <label class="form-check-label"
                                                for="exampleCheck1">{{ __('dashboard/admins.admin-form.show_in_team') }}</label>
                                        </div>

                                        <!-- Submit button -->
                                        <div class="col-md-12 text-start mt-2">
                                            <button class="btn btn-primary w-100"
                                                type="submit">{{ __('dashboard/buttons.submit_btn') }}</button>
                                        </div>
                                    </div>
                                </form>
                                <!-- Form END -->
                            </div>
                        </div>
                        <!-- Card END -->
                    </div>
                </div>
            </div>
        </section>
        <!-- ======================= Main contain END -->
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
    <script src="{{ asset('assets/vendor/quill/js/quill.min.js') }}"></script>
    <!-- view -->
    <script src="{{ asset('assets/js/admin-update.js') }}"></script>


@endsection
