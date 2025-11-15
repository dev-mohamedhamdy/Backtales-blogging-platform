@extends('Dashboard.layout')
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
                        <h2>Verify Owner Access</h2>
                        <p class="mt-3">To verify that the request comes from the owner, please enter the password.</p>
                        <!-- Form START -->
                        <form class="mt-4" method="POST" action="{{ route('admin.update-sensitive') }}">
                            @method('PUT')
                            @csrf

                            <!-- Password -->
                            <div class="mb-3 position-relative">
                                <label class="form-label" for="signupPassword">Password</label>
                                <div class="input-group show_pass_container">
                                    <input name="password" type="password" class="form-control" id="signupPassword" placeholder="*********">
                                    <i class="bi bi-eye btn_show_pass toggle-password" onclick="togglePassword()" tabindex="-1"></i>
                                </div>
                                @error('password')                                    
                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                            <div>
                                <input hidden value="{{ $id }}" name="id" type="text">
                                <input hidden value="{{ $oldRequest }}" name="oldReqeust" type="text">
                            </div>

                            <!-- Button -->
                            <div class="row align-items-center">
                                <div class="col-12 mt-3">
                                    <button type="submit" class="btn btn-success col-12">Submit</button>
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

