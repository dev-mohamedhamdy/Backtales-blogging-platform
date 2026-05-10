<!-- Card START -->
<div class="card border subscribers-table">
    <!-- Card body START -->
    <div class="card-body p-3 pb-0">

        <!-- Search and select START -->
        <div class="row g-3 align-items-center justify-content-between mb-3">
            <div class="col-md-3">
                <!-- Short by filter -->
                <form>
                    <select class="form-select z-index-9 bg-transparent" id="sort-select" aria-label=".form-select-sm">
                    <option value="">{{ __('dashboard/users.email-subscribers.sort_by') }}</option>
                    <option value="user" @selected(request()->get('sort') == 'user')>{{ __('dashboard/users.email-subscribers.user') }}</option>
                    <option value="guest" @selected(request()->get('sort') == 'guest')>{{ __('dashboard/users.email-subscribers.guest') }}</option>
                    </select>
                </form>
            </div>
        </div>
        <!-- Search and select END -->

        <!-- Tabs content START -->
        <div class="tab-content py-0 my-0">
            <!-- Tabs content item START -->
            <div class="tab-pane fade show active" id="nav-list-tab">
                <!-- Table START -->
                <div class="table-responsive border-0 table-height">
                    <table class="table align-middle p-4 mb-0 table-hover">
                        <!-- Table head -->
                        <thead class="table-dark">
                            <tr>
                                <th scope="col" class="border-0" ><p class="text-nowrap d-inline">#</p></th>
                                <th scope="col" class="border-0" ><p class="text-nowrap d-inline">{{ __('dashboard/users.email-subscribers.email') }}</p></th>
                                <th scope="col" class="border-0" ><p class="text-nowrap d-inline">{{ __('dashboard/users.email-subscribers.join_date') }}</p></th>
                                <th scope="col" class="border-0" ><p class="text-nowrap d-inline">{{ __('dashboard/users.email-subscribers.type') }}</p></th>
                                <th scope="col" class="border-0" ><p class="text-nowrap d-inline">{{ __('dashboard/users.email-subscribers.action') }}</p></th>
                            </tr>
                        </thead>

                        <!-- Table body START -->
                        <tbody class="border-top-0">
                            @foreach ($subscribers as $subscriber)
                                <!-- Table row -->
                                <tr>
                                    <!-- Table data -->
                                    <td>{{ ($subscribers->currentPage() - 1) * $subscribers->perPage() + $loop->iteration }}</td>
                                    <!-- Table data -->
                                    <td>{{ $subscriber->email }}</td>
                                    <!-- Table data -->
                                    <td>
                                        {{ request()->is('en/*') 
                                            ? \Carbon\Carbon::parse($subscriber->created_at)->format('d M Y') 
                                            : \Carbon\Carbon::parse($subscriber->created_at)->translatedFormat('d M Y') 
                                        }}
                                    </td>
                                    <!-- Table data -->
                                    <td>{{ $subscriber->type == 'user' ? __('dashboard/users.email-subscribers.user') : __('dashboard/users.email-subscribers.guest') }}</td>
                                    <!-- Table data -->
                                    <td>
                                        <button 
                                            class="btn btn-light btn-round mb-0"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#generalModal" 
                                            data-x-id="{{ $subscriber->email }}" 
                                            data-x-name="{{ $subscriber->email }}"
                                            data-message-modal="{{ __('dashboard/users.email-subscribers.modal_delete_msg') }}"
                                            data-header-modal="{{ __('dashboard/users.email-subscribers.modal_delete_header') }}"
                                            data-btn-class-modal="btn-danger"
                                            data-btn-class-rem-modal="btn-success"
                                            data-btn-content-modal="{{ __('dashboard/users.email-subscribers.modal_delete_btn') }}" 
                                            data-bs-placement="top" 
                                            title="{{ __('dashboard/users.email-subscribers.delete_title') }}"
                                        ><i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                        <!-- Table body END -->
                    </table>
                    <div class="board-message {{ count($subscribers) !== 0 ? 'd-none' : '' }}">
                        <div class="d-flex flex-column align-items-center justify-content-center">
                            <!-- Icon -->
                            <i class="bi bi-inbox fs-1 text-muted mb-3"></i>
                            <!-- Title -->
                            <h5 class="fw-bold mb-1">
                                {{ __('dashboard/users.email-subscribers.no_subscribers_yet') }}
                            </h5>
                            <!-- Description -->
                            <p class="text-muted mb-0">
                                {{ __('dashboard/users.email-subscribers.no_subscribers_desc') }}
                            </p>
                        </div>
                    </div>
                </div>
                <!-- Table END -->
            </div>
            <!-- Tabs content item END -->
        </div>
        <!-- Tabs content END -->
    </div>
    <!-- Card body END -->

    <!-- Card Footer START -->
    <div class="card-footer p-3">
        <!-- Pagination START -->
        {{ $subscribers->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom') }}
        <!-- Pagination END -->
    </div>
    <!-- Card Footer END -->
</div>
<!-- Card END -->