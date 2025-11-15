@extends('Dashboard.layout')
@section('main')

  <!-- **************** MAIN CONTENT START **************** -->
  <main>
    <!-- ======================= Main contain START -->
    <div class="alert alert-danger d-none ownership-alert" role="alert">
      <p class="d-inline">You are about to lose your ownership of this site and grant the owner role to <span class="fw-bold">{{ $admin->f_name }}</span>.</p>
    </div>
    <section class="py-4">
      <div class="container">
        <div class="row pb-4">
          <div class="col-12">
            <!-- Title -->
            <h1 class="mb-0 h2">Manage Administrator</h1>
          </div>
        </div>
        <div class="row">
          <div class="col-12">
            <!-- Chart START -->
            <div class="card border">
              <!-- Card body -->
              <div class="card-body">


                <!-- Form START -->
                <form id="post-form" action="{{ route('admin.update', $admin) }}" method="POST">
                  @csrf
                  @method("PUT")
                  <!-- Main form -->
                  <div class="row">
                    <!-- Full name -->
                    <div class="mb-3">
                        <div class=" mb-3 position-relative d-flex w-100 gap-2">
                            <div class="w-100">
                                <label class="form-label">First name</label>
                                <input type="text" value="{{ old('f_name') ?? $admin->f_name }}" name="f_name" class="form-control" placeholder="First name">
                                @error('f_name')                                    
                                <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                    {{ $message }}
                                </div>
                                @enderror
                            </div>
                            <div class="w-100">
                                <label class="form-label">Last name</label>
                                <input type="text" value="{{ old('l_name') ?? $admin->l_name  }}" name="l_name" class="form-control" placeholder="Last name" >
                                @error('l_name')                                    
                                    <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                        {{ $message }}
                                    </div>
                                @enderror
                            </div>
                      </div>
                    </div>

                    <!-- Email -->
                    <div class="mb-3">
                      <label class="form-label">Email</label>
                      <input  value="{{ old('email') ?? $admin->email  }}" name="email" class="form-control" type="text" placeholder="example@gmail.com" @readonly(Auth::guard('admin')->user()->role != "owner")> 
                      @error('email')                                    
                          <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                              {{ $message }}
                          </div>
                      @enderror
                    </div>

                    <!-- Role -->
                    @if (Auth::guard('admin')->user()->role == "owner")    
                    <div class="mb-3 position-relative">
                      <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select class="form-select roles" aria-label="Default select example" name="role" {{ Auth::guard('admin')->user()->role != "owner" || $admin->role == "owner" ? "hidden":"" }}>
                          <option value="0" @selected(old('role', array_search($admin->role, config('admins.role')) ) == 0)>Writer</option>
                          <option value="1" @selected(old('role', array_search($admin->role, config('admins.role')) ) == 1)>Administrator</option>
                          @if (!has_owner() || auth()->guard('admin')->user()->role == 'owner')
                            <option value="2" @selected(old('role', array_search($admin->role, config('admins.role')) ) == 2)>Owner</option>
                          @endif
                        </select>
                        @error('role')                                    
                            <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                                {{ $message }}
                            </div>
                        @enderror
                      </div>
                    </div>
                    @endif
                    @if (Auth::guard('admin')->user()->role != "owner")    
                    <div class="mb-3 position-relative">
                      <div class="mb-3">
                        <input type="hidden" name="role" value="{{ array_search($admin->role, config('admins.role') ) }}">
                      </div>
                    </div>
                    @endif

                    <!-- gender -->
                    <div class="mb-3 position-relative">
                      <p>Gender</p>

                      @php
                          $genderIndex = array_search($admin->profile->gender ?? null, config('admins.gender'), true);
                          $selectedGender = old('gender', $genderIndex !== false ? $genderIndex : null);
                      @endphp
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="genderMale" value="1" @checked((string) $selectedGender === '1')>
                        <label class="form-check-label" for="genderMale">
                          Male
                        </label>
                      </div>
                      <div class="form-check">
                        <input class="form-check-input" type="radio" name="gender" id="genderFemale" value="0" @checked((string) $selectedGender === '0')>
                        <label class="form-check-label" for="genderFemale">
                          Female
                        </label>
                      </div>
                      @error('gender')                                    
                          <div class="alert alert-danger p-0 px-1 ms_input_validate" role="alert">
                              {{ $message }}
                          </div>
                      @enderror
                    </div>

                    <!-- Checkbox -->
                    <div class="mb-3 position-relative">
                      <input name="show_in_team" @checked(old('show_in_team', $admin->profile->show_in_team ) == true) type="checkbox" class="form-check-input" id="exampleCheck1">
                      <label class="form-check-label" for="exampleCheck1">Display as part of the team</label>
                    </div>
                    <!-- Create Categorie button -->
                    <div class="col-md-12 text-start mt-2">
                      <button class="btn btn-primary w-100" type="submit">
                        Update
                      </button>
                    </div>
                  </div>
                </form>
                <!-- Form END -->
              </div>
            </div>
            <!-- Chart END -->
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

