@extends('Web.layout')
@section('title', __('web/pages.help.page_title') . ' | ' . config('app.name'))
@section('description', __('web/pages.help.page_description', ['app_name' => config('app.name')]))
@section('author', config('app.name'))

@section('og-title', __('web/pages.help.og_title') . ' | ' . config('app.name'))
@section('og-description', __('web/pages.help.og_description'))
@section('og-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('og-type', 'website')

@section('twitter-title', __('web/pages.help.og_title') . ' | ' . config('app.name'))
@section('twitter-description', __('web/pages.help.og_description'))
@section('twitter-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- =======================
    Main content START -->
        <section class="position-relative pt-0">
            <div class="container">

                <div class="bg-primary bg-opacity-10 rounded-4 p-4 p-md-5 mb-4 position-relative overflow-hidden mt-2">

                    <svg class="position-absolute top-0 end-0 opacity-25 mt-n5 me-n5" width="250" height="250"
                        viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0 0 L100 0 L100 100 Z" fill="#0d6efd" opacity="0.1"></path>
                        <circle cx="80" cy="20" r="30" fill="#0d6efd" opacity="0.2"></circle>
                    </svg>

                    <div class="row align-items-center position-relative">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-3 text-dark">
                                {{ __('web/pages.help.header_title') }}
                            </h2>

                            <p class="text-secondary mb-0 lg shadow-none" style="max-width: 600px; line-height: 1.6;">
                                {{ __('web/pages.help.header_desc') }}
                            </p>
                        </div>

                        <div class="col-md-4 text-center d-none d-md-block">
                            <div class="position-relative">
                                <i class="bi bi-patch-question-fill text-primary"
                                    style="font-size: 100px; filter: drop-shadow(2px 4px 6px rgba(13, 110, 253, 0.2));"></i>
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge border border-light rounded-circle bg-success p-2">
                                    <span class="visually-hidden">{{ __('web/pages.help.support_online') }}</span>
                                </span>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Categories -->
                <div class="row g-3 mb-4" id="help-categories"></div>

                <!-- Topics -->
                <div class="card border-0 shadow-sm rounded-4 p-4" id="help-topics-section">
                    <h5 class="fw-bold mb-3">{{ __('web/pages.help.help_topics') }}</h5>
                    <div class="list-group list-group-flush" id="help-topics-container">
                        <div class="text-muted">{{ __('web/pages.help.select_category') }}</div>
                    </div>
                </div>

            </div>
        </section>
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection

@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection

@php
    $helpDataArray = [
        'account' => [
            'title' => __('web/pages.help.account_title'),
            'icon'  => 'bi-person-lock',
            'color' => 'primary',
            'items' => [
                ['q' => __('web/pages.help.account_q1'), 'a' => __('web/pages.help.account_a1')],
                ['q' => __('web/pages.help.account_q2'), 'a' => __('web/pages.help.account_a2')],
                ['q' => __('web/pages.help.account_q3'), 'a' => __('web/pages.help.account_a3')],
                ['q' => __('web/pages.help.account_q4'), 'a' => __('web/pages.help.account_a4')],
                ['q' => __('web/pages.help.account_q5'), 'a' => __('web/pages.help.account_a5')]
            ]
        ],
        'search' => [
            'title' => __('web/pages.help.search_title'),
            'icon'  => 'bi-search',
            'color' => 'success',
            'items' => [
                ['q' => __('web/pages.help.search_q1'), 'a' => __('web/pages.help.search_a1')],
                ['q' => __('web/pages.help.search_q2'), 'a' => __('web/pages.help.search_a2')],
                ['q' => __('web/pages.help.search_q3'), 'a' => __('web/pages.help.search_a3')]
            ]
        ],
        'home' => [
            'title' => __('web/pages.help.home_title'),
            'icon'  => 'bi-house',
            'color' => 'primary',
            'items' => [
                ['q' => __('web/pages.help.home_q1'), 'a' => __('web/pages.help.home_a1')],
                ['q' => __('web/pages.help.home_q2'), 'a' => __('web/pages.help.home_a2')],
                ['q' => __('web/pages.help.home_q3'), 'a' => __('web/pages.help.home_a3')]
            ]
        ],
        'categories' => [
            'title' => __('web/pages.help.categories_title'),
            'icon'  => 'bi-folder',
            'color' => 'warning',
            'items' => [
                ['q' => __('web/pages.help.categories_q1'), 'a' => __('web/pages.help.categories_a1')],
                ['q' => __('web/pages.help.categories_q2'), 'a' => __('web/pages.help.categories_a2')],
                ['q' => __('web/pages.help.categories_q3'), 'a' => __('web/pages.help.categories_a3')]
            ]
        ],
        'tags' => [
            'title' => __('web/pages.help.tags_title'),
            'icon'  => 'bi-tags',
            'color' => 'info',
            'items' => [
                ['q' => __('web/pages.help.tags_q1'), 'a' => __('web/pages.help.tags_a1')],
                ['q' => __('web/pages.help.tags_q2'), 'a' => __('web/pages.help.tags_a2')],
                ['q' => __('web/pages.help.tags_q3'), 'a' => __('web/pages.help.tags_a3')]
            ]
        ],
        'posts_view' => [
            'title' => __('web/pages.help.posts_view_title'),
            'icon'  => 'bi-file-text',
            'color' => 'primary',
            'items' => [
                ['q' => __('web/pages.help.posts_view_q1'), 'a' => __('web/pages.help.posts_view_a1')],
                ['q' => __('web/pages.help.posts_view_q2'), 'a' => __('web/pages.help.posts_view_a2')],
                ['q' => __('web/pages.help.posts_view_q3'), 'a' => __('web/pages.help.posts_view_a3')],
                ['q' => __('web/pages.help.posts_view_q4'), 'a' => __('web/pages.help.posts_view_a4')]
            ]
        ],
        'comments' => [
            'title' => __('web/pages.help.comments_title'),
            'icon'  => 'bi-chat-dots',
            'color' => 'secondary',
            'items' => [
                ['q' => __('web/pages.help.comments_q1'), 'a' => __('web/pages.help.comments_a1')],
                ['q' => __('web/pages.help.comments_q2'), 'a' => __('web/pages.help.comments_a2')],
                ['q' => __('web/pages.help.comments_q3'), 'a' => __('web/pages.help.comments_a3')],
                ['q' => __('web/pages.help.comments_q4'), 'a' => __('web/pages.help.comments_a4')],
                ['q' => __('web/pages.help.comments_q5'), 'a' => __('web/pages.help.comments_a5')],
                ['q' => __('web/pages.help.comments_q6'), 'a' => __('web/pages.help.comments_a6')]
            ]
        ],
        'author' => [
            'title' => __('web/pages.help.author_title'),
            'icon'  => 'bi-person',
            'color' => 'dark',
            'items' => [
                ['q' => __('web/pages.help.author_q1'), 'a' => __('web/pages.help.author_a1')],
                ['q' => __('web/pages.help.author_q2'), 'a' => __('web/pages.help.author_a2')],
                ['q' => __('web/pages.help.author_q3'), 'a' => __('web/pages.help.author_a3')]
            ]
        ],
        'technical' => [
            'title' => __('web/pages.help.technical_title'),
            'icon'  => 'bi-tools',
            'color' => 'danger',
            'items' => [
                ['q' => __('web/pages.help.technical_q1'), 'a' => __('web/pages.help.technical_a1')],
                ['q' => __('web/pages.help.technical_q2'), 'a' => __('web/pages.help.technical_a2')],
                ['q' => __('web/pages.help.technical_q3'), 'a' => __('web/pages.help.technical_a3')]
            ]
        ],
        'privacy' => [
            'title' => __('web/pages.help.privacy_title'),
            'icon'  => 'bi-shield-lock',
            'color' => 'success',
            'items' => [
                ['q' => __('web/pages.help.privacy_q1'), 'a' => __('web/pages.help.privacy_a1')],
                ['q' => __('web/pages.help.privacy_q2'), 'a' => __('web/pages.help.privacy_a2')],
                ['q' => __('web/pages.help.privacy_q3'), 'a' => __('web/pages.help.privacy_a3')]
            ]
        ],
        'contact' => [
            'title' => __('web/pages.help.contact_title'),
            'icon'  => 'bi-envelope',
            'color' => 'primary',
            'items' => [
                ['q' => __('web/pages.help.contact_q1'), 'a' => __('web/pages.help.contact_a1')],
                ['q' => __('web/pages.help.contact_q2'), 'a' => __('web/pages.help.contact_a2')],
                ['q' => __('web/pages.help.contact_q3'), 'a' => __('web/pages.help.contact_a3')]
            ]
        ]
    ];
@endphp

<script>
    const helpData = @json($helpDataArray);
</script>
<script src="{{ asset('assets/js/help.js') }}"></script>
@endsection