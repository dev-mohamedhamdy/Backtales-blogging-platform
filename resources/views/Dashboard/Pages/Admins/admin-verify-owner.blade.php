@extends('Dashboard.layout')
@section('title', 'Verify Ownership | Dashboard')
@section('description', 'Authenticating administrative privileges and verifying account ownership for secure system access.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

        <!-- =======================
        Inner intro START -->
        <section>
            <div class="container">
                <div class="row">
                    <div class="col-md-10 col-lg-8 col-xl-6 mx-auto">
                        <div class="bg-primary bg-opacity-10 rounded p-4 p-sm-5">
                            <h2>{{ __('dashboard/admins.admin-verify-owner.title') }}</h2>
                            <p class="mt-3">{{ __('dashboard/admins.admin-verify-owner.description') }}</p>
                            <!-- Form START -->
                            <form class="mt-4" method="POST" action="{{ route('admin.update-sensitive') }}">
                                @method('PUT')
                                @csrf

                                <!-- Password -->
                                <div class="mb-3 position-relative">
                                    <div class="w-100">
                                        <label class="form-label"
                                            for="password">{{ __('dashboard/admins.admin-verify-owner.password_label') }}</label>
                                        <div class="input-group show_pass_container">
                                            <input type="password" name="password" class="form-control" id="password"
                                                placeholder="{{ __('dashboard/admins.admin-verify-owner.password_placeholder') }}">
                                            <i class="bi bi-eye btn_show_pass toggle-password" tabindex="-1"></i>
                                        </div>
                                        @error('password')
                                            <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                                {{ $message }}
                                            </div>
                                        @enderror
                                    </div>
                                </div>
                                <div>
                                    <input hidden value="{{ $id }}" name="id" type="text">
                                    <input hidden value="{{ $oldRequest }}" name="oldReqeust" type="text">
                                </div>

                                <!-- Button -->
                                <div class="row align-items-center">
                                    <div class="col-12 mt-3">
                                        <button type="submit"
                                            class="btn btn-success col-12">{{ __('dashboard/buttons.submit_btn') }}</button>
                                    </div>
                                </div>
                            </form>
                            <!-- Form END -->
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- =======================
        Inner intro END -->

    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- =======================
        JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

@endsection
