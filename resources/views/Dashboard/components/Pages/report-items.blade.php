@foreach ($reports as $report)
    <!-- Card item START -->
    <div class="card border rounded-3 p-4 mb-2 report-item">
        <div class="row g-3">
            <div class="col-sm-12">

                <!-- Report Box START -->
                <div class="border rounded-3 p-3 mt-3 bg-light border-start border-danger border-3">
                    <div class="d-flex align-items-start justify-content-between flex-wrap gap-2">

                        <!-- Reporter Info -->
                        <div class="d-flex">
                            <img class="avatar avatar-sm rounded-circle me-2" referrerpolicy="no-referrer"
                                src="{{ avatar_url($report->user, 'web') }}" alt="reporter">

                            <div>
                                <a href="{{ route('user.details', $report->user) }}">
                                    <h6 class="mb-0">{{ $report->user->f_name . ' ' . $report->user->l_name }}</h6>
                                </a>
                                <small class="text-muted">
                                    {{ __('dashboard/main.reports.reported_at') }}:
                                    {{ request()->is('en/*')
                                        ? \Carbon\Carbon::parse($report->created_at)->format('d M Y')
                                        : \Carbon\Carbon::parse($report->created_at)->translatedFormat('d M Y') }}
                                </small>

                                <div class="text-danger small mt-1">
                                    {{ __('dashboard/main.reports.reason') }}: {{ __('dashboard/main.reports.'.$report->report) }}
                                </div>
                            </div>
                        </div>

                        <!-- Report Actions -->
                        <div class="d-flex gap-2">
                            <button class="btn btn-sm btn-outline-secondary" x-report-id="{{ $report->id }}"
                                data-bs-toggle="modal" data-bs-target="#generalModal" data-x-submit="ignore-report"
                                data-x-id="{{ $report->id }}"
                                data-x-name="{{ $report->user->f_name . ' ' . $report->user->l_name }}"
                                data-message-modal="{{ __('dashboard/main.reports.modal_ignore_msg') }}"
                                data-header-modal="{{ __('dashboard/main.reports.modal_ignore_header') }}" data-btn-class-modal="btn-danger"
                                data-btn-class-rem-modal="btn-success" data-btn-content-modal="{{ __('dashboard/main.reports.modal_ignore_btn') }}"
                                data-accept="false" data-bs-placement="top">
                                <span class="ignore-content d-flex justify-content-center align-items-center gap-3">
                                    {{ __('dashboard/main.reports.ignore') }}
                                </span>
                                <span
                                    class="ignore-loading d-flex justify-content-center align-items-center gap-3 d-none">
                                    <div class="loader"></div>
                                    {{ __('dashboard/main.reports.loading') }}
                                </span>
                            </button>

                            <button
                                class="{{ $report->user->status != 'ban' ? 'btn-danger' : 'btn-success' }} btn btn-sm ban-reporter ban-btn"
                                data-x-status="{{ $report->user->status }}" x-user-id="{{ $report->user->id }}">
                                {{ $report->user->status != 'ban' ? __('dashboard/main.reports.ban') : __('dashboard/main.reports.unban') }}
                            </button>
                        </div>

                    </div>
                </div>
                <!-- Report Box END -->

                <!-- Comment -->
                <div class="my-4 d-flex">

                    <!-- Avatar -->
                    <img class="avatar avatar-md rounded-circle me-3" referrerpolicy="no-referrer"
                        src="{{ avatar_url($report->comment->user, 'web') }}" alt="avatar" />

                    <div class="w-100">

                        <!-- Header -->
                        <div class="mb-2 d-flex justify-content-between align-items-start flex-wrap gap-2">

                            <!-- Author Info -->
                            <div>
                                <a href="{{ route('user.details', $report->comment->user) }}">
                                    <h5 class="m-0">
                                        {{ $report->comment->user->f_name . ' ' . $report->comment->user->l_name }} </h5>
                                </a>
                                <span class="small text-muted">
                                    @php
                                        $date = \Carbon\Carbon::parse($report->comment->created_at);
                                        if (request()->is('en/*')) {
                                            echo $date->format('M j, Y \a\t g:i a');
                                        } else {
                                            echo $date->locale(app()->getLocale())->translatedFormat('j M Y في g:i a');
                                        }
                                    @endphp
                                </span>
                            </div>

                            <!-- Actions -->
                            <div class="d-flex align-items-center gap-2">
                                <button class="btn btn-sm btn-outline-danger" data-bs-toggle="modal"
                                    data-bs-target="#generalModal" data-x-submit="delete-comment"
                                    data-x-id="{{ $report->comment->id }}"
                                    data-x-name="{{ $report->comment->user->f_name . ' ' . $report->comment->user->l_name }}"
                                    data-message-modal="{{ __('dashboard/main.reports.modal_delete_msg') }}"
                                    data-header-modal="{{ __('dashboard/main.reports.modal_delete_header') }}" data-btn-class-modal="btn-danger"
                                    data-btn-class-rem-modal="btn-success" data-btn-content-modal="{{ __('dashboard/main.reports.modal_delete_btn') }}"
                                    data-accept="false" data-bs-placement="top">
                                    <span class="delete-content d-flex justify-content-center align-items-center gap-3">
                                        {{ __('dashboard/main.reports.delete') }}
                                    </span>
                                    <span
                                        class="delete-loading d-flex justify-content-center align-items-center gap-3 d-none">
                                        <div class="loader"></div>
                                        {{ __('dashboard/main.reports.loading') }}
                                    </span>
                                </button>

                                <button
                                    class="{{ $report->comment->user->status != 'ban' ? 'btn-danger' : 'btn-success' }} btn btn-sm ban-author-user ban-btn"
                                    data-x-status="{{ $report->comment->user->status }}"
                                    x-user-id="{{ $report->comment->user->id }}">
                                    {{ $report->comment->user->status != 'ban' ? __('dashboard/main.reports.ban') : __('dashboard/main.reports.unban') }}
                                </button>
                            </div>

                        </div>

                        <!-- Content -->
                        <p class="mb-0">
                            {!! nl2br(e($report->comment->content)) !!}
                        </p>

                    </div>
                </div>

            </div>
        </div>
    </div>
    <!-- Card item END -->
@endforeach
<!-- Empty State START -->
<div
    class="card border-0 shadow-sm rounded-3 p-5 text-center no-reports-board {{ count($reports) != 0 ? 'd-none' : '' }}">

    <!-- Icon -->
    <div class="mb-3">
        <i class="bi bi-check-circle fs-1 text-success"></i>
    </div>

    <!-- Title -->
    <h4 class="fw-bold mb-2">
        {{ __('dashboard/main.reports.no_reports_found') }}
    </h4>

    <!-- Description -->
    <p class="text-muted mb-4">
        {{ __('dashboard/main.reports.no_reports_desc') }}
    </p>
</div>
<!-- Empty State END -->