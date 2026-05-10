@extends('Dashboard.layout')
@section('title', __('dashboard/main.contact-inbox.page_title'))
@section('description', __('dashboard/main.contact-inbox.page_description'))
@section('main')
    <main class="messages-page">
        <section class="pt-4">
            <div class="container">
                <div class="row">
                    <!-- Sidebar -->
                    <div class="col-md-5 col-lg-4 col-xl-4">
                        <div class="offcanvas offcanvas-start" tabindex="-1" id="messagesSidebar">

                            <div class="offcanvas-header border-bottom">
                                <h5 class="offcanvas-title">{{ __('dashboard/main.contact-inbox.incoming_messages') }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
                            </div>
                            <div class="offcanvas-body p-0">
                                <div class="card shadow-sm messages-sidebar-card h-100">

                                    <div class="card-header bg-white border-bottom py-3 d-none d-md-block">
                                        <h5 class="mb-0">{{ __('dashboard/main.contact-inbox.incoming_messages') }}</h5>
                                    </div>

                                    <div class="card-body p-0 messages-sidebar-body d-flex flex-column messages-list">

                                        <ul class="list-unstyled mb-0 flex-grow-1 overflow-auto messages-ul">
                                            <!-- Empty State -->
                                            <li class="text-center {{ count($messages) > 0 ? 'd-none' : '' }} no-messages-list">
                                                <div
                                                    class="d-flex flex-column align-items-center justify-content-center text-muted default-list-message">

                                                    <i class="bi bi-inbox fs-1 mb-3"></i>

                                                    <h6 class="fw-bold">{{ __('dashboard/main.contact-inbox.no_messages_yet') }}</h6>

                                                    <p class="small mb-0">
                                                        {{ __('dashboard/main.contact-inbox.no_messages_desc') }}
                                                    </p>

                                                </div>
                                            </li>
                                            <div class="{{ count($messages) == 0 ? 'd-none' : '' }}">
                                                <div class="main-content">
                                                    @include('Dashboard.components.Pages.inbox-list-messages')
                                                </div>
                                                <div class="text-center py-3 list-loader {{ count($messages) < 50 ? 'd-none' : '' }}">
                                                    <div id="load-more-sentinel"></div>
                                                    <div class="spinner-border spinner-border-sm text-primary" role="status"></div>
                                                </div>
                                            </div>
                                        </ul>
                                        <div class="p-3 border-top delete_all_container {{ !$has_message_replied ? 'd-none' : '' }}">
                                            <button data-bs-toggle="modal" data-bs-target="#generalModal"
                                                data-x-submit="delete-all"
                                                data-message-modal="{{ __('dashboard/main.contact-inbox.modal_delete_all_msg') }}"
                                                data-header-modal="{{ __('dashboard/main.contact-inbox.modal_delete_all_header') }}" data-btn-class-modal="btn-danger"
                                                data-btn-class-rem-modal="btn-success" data-btn-content-modal="{{ __('dashboard/main.contact-inbox.modal_delete_btn') }}"
                                                data-accept="false" data-bs-placement="top"
                                                class="btn btn-outline-danger w-100" id="ignore-message-btn">
                                                <i class="bi bi-trash me-2"></i>
                                                {{ __('dashboard/main.contact-inbox.delete_replied_messages') }}
                                            </button>
                                        </div>

                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Message Content -->
                    <div class="col-12 col-md-7 col-lg-8 col-xl-8 message-container">
                        @include('Dashboard.components.Pages.contact-inbox-message')
                    </div>

                </div>
            </div>
        </section>
        @include('Dashboard.components.bootstrap-modal')
        @include('notify::components.notify')
    </main>
    <meta name="contact-messages-destroy" content="{{ route('contact.messages.destroy') }}">
    <meta name="contact-messages-destroy-all" content="{{ route('contact.messages.destroy.all') }}">
    <meta name="contact-messages-delete-ban" content="{{ route('contact.messages.delete-ban') }}">
    <meta name="contact-messages-reply" content="{{ route('contact.message.reply') }}">
    <meta name="contact-inbox" content="{{ route('contact.inbox') }}">
@endsection


@section('scripts')

@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
<script src="{{ asset('assets/js/bootstrap-modal.js') }}"></script>
<script src="{{ asset('assets/js/laravel-notify-ajax.js') }}"></script>
<script src="{{ asset('assets/js/contact-inbox.js') }}"></script>
@endsection