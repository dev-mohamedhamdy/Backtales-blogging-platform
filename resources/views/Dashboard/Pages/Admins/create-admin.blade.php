@extends('Dashboard.layout')
@section('title', 'Add New Admin | Dashboard')
@section('description', 'Create a new administrative account and assign specific roles and permissions to the system.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Main contain START -->
        <section class="py-4">
            <div class="container">
                <div class="row pb-4">
                    <div class="col-12">
                        <!-- Title -->
                        <h1 class="mb-0 h2">{{ __('dashboard/admins.create-admin.title') }}</h1>
                    </div>
                </div>
                <div class="row">
                    <div class="col-12">
                        <!-- Card START -->
                        <div class="card border">
                            <div class="card-body">
                                <!-- Form START -->
                                <form id="post-form" method="POST" action="{{ route('admin.register') }}">
                                    @csrf
                                    <!-- Main form -->
                                    <div class="row">
                                        <!-- Full name -->
                                        <div class="mb-3">
                                            <div class=" mb-3 position-relative d-flex w-100 gap-2">
                                                <div class="w-100">
                                                    <label
                                                        class="form-label">{{ __('dashboard/admins.admin-form.first_name') }}</label>
                                                    <input type="text" value="{{ old('f_name') }}" name="f_name"
                                                        class="form-control"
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
                                                    <input type="text" value="{{ old('l_name') }}" name="l_name"
                                                        class="form-control"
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
                                            <input class="form-control" value="{{ old('email') }}" name="email"
                                                type="text"
                                                placeholder="{{ __('dashboard/admins.admin-form.email_placeholder') }}">
                                            @error('email')
                                                <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <!-- Password -->
                                        <div class="mb-3 position-relative d-flex w-100 gap-2">
                                            <div class="w-100">
                                                <label class="form-label"
                                                    for="password">{{ __('dashboard/admins.admin-form.password') }}</label>
                                                <div class="input-group show_pass_container">
                                                    <input type="password" name="password" class="form-control"
                                                        id="password"
                                                        placeholder="{{ __('dashboard/admins.admin-form.password_placeholder') }}">
                                                    <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                                </div>
                                                @error('password')
                                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                            <div class="w-100">
                                                <label class="form-label"
                                                    for="confirmPassword">{{ __('dashboard/admins.admin-form.confirm_password') }}</label>
                                                <div class="input-group show_pass_container">
                                                    <input type="password" name="password_confirmation" class="form-control"
                                                        id="confirmPassword"
                                                        placeholder="{{ __('dashboard/admins.admin-form.confirm_password_placeholder') }}">
                                                    <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                                </div>
                                                @error('password')
                                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- Role -->
                                        <div class="mb-3 position-relative">
                                            <div class="mb-3">
                                                <label
                                                    class="form-label">{{ __('dashboard/admins.admin-form.role') }}</label>
                                                <select class="form-select" name="role"
                                                    aria-label="Default select example">
                                                    <option @selected(old('role') == 0) value="0">
                                                        {{ __('dashboard/admins.admin-roles.writer') }}</option>
                                                    <option @selected(old('role') == 1) value="1">
                                                        {{ __('dashboard/admins.admin-roles.admin') }}</option>
                                                    @if (!has_owner())
                                                        <option @selected(old('role') == 2) value="2">
                                                            {{ __('dashboard/admins.admin-roles.owner') }}</option>
                                                    @endif
                                                </select>
                                                @error('role')
                                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                        {{ $message }}
                                                    </div>
                                                @enderror
                                            </div>
                                        </div>

                                        <!-- gender -->
                                        <div class="mb-3 position-relative">
                                            <p>{{ __('dashboard/admins.admin-form.gender') }}</p>
                                            <div class="form-check">
                                                <input name="gender" @checked(old('gender') == 1) class="form-check-input"
                                                    type="radio" id="flexRadioDefault1" value="1">
                                                <label class="form-check-label" for="flexRadioDefault1">
                                                    {{ __('dashboard/admins.admin-form.gender_male') }}
                                                </label>
                                            </div>
                                            <div class="form-check">
                                                <input name="gender" @checked(old('gender') == 0 && old('gender') != null) class="form-check-input"
                                                    type="radio" id="flexRadioDefault2" value="0">
                                                <label class="form-check-label" for="flexRadioDefault2">
                                                    {{ __('dashboard/admins.admin-form.gender_female') }}
                                                </label>
                                            </div>
                                            @error('gender')
                                                <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                    {{ $message }}
                                                </div>
                                            @enderror
                                        </div>

                                        <!-- Submit button -->
                                        <div class="col-md-12 text-start">
                                            <button class="btn btn-primary w-100" type="submit">
                                                {{ __('dashboard/buttons.register_btn') }}
                                            </button>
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

@endsection
