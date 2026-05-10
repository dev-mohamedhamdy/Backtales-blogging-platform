@extends('Dashboard.layout')
@section('title', __('dashboard/main.help.page_title'))
@section('description', __('dashboard/main.help.page_description'))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- =======================
    Main content START -->
        <section class="position-relative pt-0">
            <div class="container">

                <div class="bg-primary bg-opacity-10 rounded-4 p-4 p-md-5 mb-4 position-relative overflow-hidden mt-2">

                    <!-- SVG Shape -->
                    <svg class="position-absolute top-0 end-0 opacity-25" width="200" height="200" viewBox="0 0 200 200">
                        <circle cx="100" cy="100" r="100" fill="#0d6efd" />
                    </svg>

                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2">
                                {{ __('dashboard/main.help.help_center') }}
                            </h2>
                            <p class="text-muted mb-3">
                                {{ __('dashboard/main.help.help_center_desc') }}
                            </p>
                        </div>

                        <div class="col-md-4 text-center d-none d-md-block">
                            <i class="bi bi-life-preserver text-primary" style="font-size: 80px;"></i>
                        </div>
                    </div>

                </div>

                <!-- Categories -->
                <div class="row g-3 mb-4" id="help-categories"></div>

                <!-- Topics -->
                <div class="card border-0 shadow-sm rounded-4 p-4" id="help-topics-section">
                    <h5 class="fw-bold mb-3">{{ __('dashboard/main.help.help_topics') }}</h5>
                    <div class="list-group list-group-flush" id="help-topics-container">
                        <div class="text-muted">{{ __('dashboard/main.help.select_category') }}</div>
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
<script>
    const helpData = {

        general: {
            title: @json(__('dashboard/main.help.general_title')),
            icon: "bi-info-circle",
            color: "primary",
            items: [{
                    q: @json(__('dashboard/main.help.general_q1')),
                    a: @json(__('dashboard/main.help.general_a1'))
                },
                {
                    q: @json(__('dashboard/main.help.general_q2')),
                    a: @json(__('dashboard/main.help.general_a2'))
                },
                {
                    q: @json(__('dashboard/main.help.general_q3')),
                    a: @json(__('dashboard/main.help.general_a3'))
                }
            ]
        },

        posts: {
            title: @json(__('dashboard/main.help.posts_title')),
            icon: "bi-file-text",
            color: "primary",
            items: [{
                    q: @json(__('dashboard/main.help.posts_q1')),
                    a: @json(__('dashboard/main.help.posts_a1'))
                },
                {
                    q: @json(__('dashboard/main.help.posts_q2')),
                    a: @json(__('dashboard/main.help.posts_a2'))
                },
                {
                    q: @json(__('dashboard/main.help.posts_q3')),
                    a: @json(__('dashboard/main.help.posts_a3'))
                },
                {
                    q: @json(__('dashboard/main.help.posts_q4')),
                    a: @json(__('dashboard/main.help.posts_a4'))
                },
                {
                    q: @json(__('dashboard/main.help.posts_q5')),
                    a: @json(__('dashboard/main.help.posts_a5'))
                },
                {
                    q: @json(__('dashboard/main.help.posts_q6')),
                    a: @json(__('dashboard/main.help.posts_a6'))
                },
                {
                    q: @json(__('dashboard/main.help.posts_q7')),
                    a: @json(__('dashboard/main.help.posts_a7'))
                },
                {
                    q: @json(__('dashboard/main.help.posts_q8')),
                    a: @json(__('dashboard/main.help.posts_a8'))
                }
            ]
        },

        categories: {
            title: @json(__('dashboard/main.help.categories_title')),
            icon: "bi-folder",
            color: "warning",
            items: [{
                    q: @json(__('dashboard/main.help.categories_q1')),
                    a: @json(__('dashboard/main.help.categories_a1'))
                },
                {
                    q: @json(__('dashboard/main.help.categories_q2')),
                    a: @json(__('dashboard/main.help.categories_a2'))
                },
                {
                    q: @json(__('dashboard/main.help.categories_q3')),
                    a: @json(__('dashboard/main.help.categories_a3'))
                },
                {
                    q: @json(__('dashboard/main.help.categories_q4')),
                    a: @json(__('dashboard/main.help.categories_a4'))
                }
            ]
        },

        users: {
            title: @json(__('dashboard/main.help.users_title')),
            icon: "bi-people",
            color: "success",
            items: [{
                    q: @json(__('dashboard/main.help.users_q1')),
                    a: @json(__('dashboard/main.help.users_a1'))
                },
                {
                    q: @json(__('dashboard/main.help.users_q2')),
                    a: @json(__('dashboard/main.help.users_a2'))
                },
                {
                    q: @json(__('dashboard/main.help.users_q3')),
                    a: @json(__('dashboard/main.help.users_a3'))
                },
                {
                    q: @json(__('dashboard/main.help.users_q4')),
                    a: @json(__('dashboard/main.help.users_a4'))
                }
            ]
        },

        subscribers: {
            title: @json(__('dashboard/main.help.subscribers_title')),
            icon: "bi-envelope",
            color: "danger",
            items: [{
                    q: @json(__('dashboard/main.help.subscribers_q1')),
                    a: @json(__('dashboard/main.help.subscribers_a1'))
                },
                {
                    q: @json(__('dashboard/main.help.subscribers_q2')),
                    a: @json(__('dashboard/main.help.subscribers_a2'))
                },
                {
                    q: @json(__('dashboard/main.help.subscribers_q3')),
                    a: @json(__('dashboard/main.help.subscribers_a3'))
                }
            ]
        },

        contact: {
            title: @json(__('dashboard/main.help.contact_title')),
            icon: "bi-chat",
            color: "info",
            items: [{
                    q: @json(__('dashboard/main.help.contact_q1')),
                    a: @json(__('dashboard/main.help.contact_a1'))
                },
                {
                    q: @json(__('dashboard/main.help.contact_q2')),
                    a: @json(__('dashboard/main.help.contact_a2'))
                },
                {
                    q: @json(__('dashboard/main.help.contact_q3')),
                    a: @json(__('dashboard/main.help.contact_a3'))
                },
                {
                    q: @json(__('dashboard/main.help.contact_q4')),
                    a: @json(__('dashboard/main.help.contact_a4'))
                }
            ]
        },

        notifications: {
            title: @json(__('dashboard/main.help.notifications_title')),
            icon: "bi-bell",
            color: "warning",
            items: [{
                    q: @json(__('dashboard/main.help.notifications_q1')),
                    a: @json(__('dashboard/main.help.notifications_a1'))
                },
                {
                    q: @json(__('dashboard/main.help.notifications_q2')),
                    a: @json(__('dashboard/main.help.notifications_a2'))
                }
            ]
        },

        reports: {
            title: @json(__('dashboard/main.help.reports_title')),
            icon: "bi-flag",
            color: "danger",
            items: [{
                    q: @json(__('dashboard/main.help.reports_q1')),
                    a: @json(__('dashboard/main.help.reports_a1'))
                },
                {
                    q: @json(__('dashboard/main.help.reports_q2')),
                    a: @json(__('dashboard/main.help.reports_a2'))
                },
                {
                    q: @json(__('dashboard/main.help.reports_q3')),
                    a: @json(__('dashboard/main.help.reports_a3'))
                },
                {
                    q: @json(__('dashboard/main.help.reports_q4')),
                    a: @json(__('dashboard/main.help.reports_a4'))
                },
                {
                    q: @json(__('dashboard/main.help.reports_q5')),
                    a: @json(__('dashboard/main.help.reports_a5'))
                },
                {
                    q: @json(__('dashboard/main.help.reports_q6')),
                    a: @json(__('dashboard/main.help.reports_a6'))
                }
            ]
        },

        permissions: {
            title: @json(__('dashboard/main.help.permissions_title')),
            icon: "bi-shield-lock",
            color: "secondary",
            items: [{
                    q: @json(__('dashboard/main.help.permissions_q1')),
                    a: @json(__('dashboard/main.help.permissions_a1'))
                },
                {
                    q: @json(__('dashboard/main.help.permissions_q2')),
                    a: @json(__('dashboard/main.help.permissions_a2'))
                },
                {
                    q: @json(__('dashboard/main.help.permissions_q3')),
                    a: @json(__('dashboard/main.help.permissions_a3'))
                }
            ]
        },

        web: {
            title: @json(__('dashboard/main.help.web_title')),
            icon: "bi-layout-text-window",
            color: "primary",
            items: [{
                    q: @json(__('dashboard/main.help.web_q1')),
                    a: @json(__('dashboard/main.help.web_a1'))
                },
                {
                    q: @json(__('dashboard/main.help.web_q2')),
                    a: @json(__('dashboard/main.help.web_a2'))
                },
                {
                    q: @json(__('dashboard/main.help.web_q3')),
                    a: @json(__('dashboard/main.help.web_a3'))
                },
                {
                    q: @json(__('dashboard/main.help.web_q4')),
                    a: @json(__('dashboard/main.help.web_a4'))
                },
                {
                    q: @json(__('dashboard/main.help.web_q5')),
                    a: @json(__('dashboard/main.help.web_a5'))
                }
            ]
        }

    };
</script>
<script src="{{ asset('assets/js/help.js') }}"></script>
@endsection