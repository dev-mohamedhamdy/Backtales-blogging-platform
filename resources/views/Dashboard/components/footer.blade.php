<!-- =======================
Footer START -->

<footer class="mb-3">
  <div class="container">
    <div class="card card-body bg-light">
      <div class="row align-items-center justify-content-between">
        <div class="col-lg-6">
          <!-- Copyright -->
          <div class="text-center text-lg-start">
            ©{{ now()->year }} 
            <a href="{{ route('dashboard') }}" class="text-reset btn-link">
              {{ $webSettings->copyright_text }}
            </a>. {{ __('dashboard/layout.footer.all_rights_reserved') }}
          </div>
        </div>
        <div class="col-lg-6 d-sm-flex align-items-center justify-content-center justify-content-lg-end">
          <!-- Language switcher -->
          <div class="dropup me-0 me-sm-3 mt-3 mt-md-0 text-center text-sm-end">
            <a class="dropdown-toggle text-body" href="#" role="button" id="languageSwitcher" data-bs-toggle="dropdown" aria-expanded="false">
              {{ request()->segment(1) == 'en' ? __('dashboard/layout.footer.english') : __('dashboard/layout.footer.arabic') }}
            </a>
            <ul class="dropdown-menu min-w-auto" aria-labelledby="languageSwitcher">
                @foreach(LaravelLocalization::getSupportedLocales() as $localeCode => $properties)
                    <li>
                        <a rel="alternate" class="dropdown-item" hreflang="{{ $localeCode }}" href="{{ LaravelLocalization::getLocalizedURL($localeCode, null, [], true) }}">
                            {{ $properties['native'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
          </div>
          <!-- Links -->
          <ul class="nav text-center text-sm-end justify-content-center justify-content-center mt-3 mt-md-0">
            <li class="nav-item"><a class="nav-link" href="#">{{ __('dashboard/layout.footer.terms') }}</a></li>
            <li class="nav-item"><a class="nav-link" href="#">{{ __('dashboard/layout.footer.privacy') }}</a></li>
            <li class="nav-item"><a class="nav-link pe-0" href="#">{{ __('dashboard/layout.footer.cookies') }}</a></li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</footer>
<!-- Back to top -->
<div class="back-top"><i class="bi bi-arrow-up-short"></i></div>

<!-- =======================
Footer END -->