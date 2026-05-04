<!-- Card body START -->
<div class="card-body p-3">
    <!-- Table START -->
    <div class="table-responsive border-0 admin-table">
        <table class="table align-middle p-4 mb-0 table-hover">
            <!-- Table head -->
            <thead class="table-dark">
                <tr>
                    <th scope="col" class="border-0 rounded-start">
                        <p class="text-nowrap d-inline">{{ __('dashboard/admins.admin-general.admin') }}</p>
                    </th>
                    <th scope="col" class="border-0">
                        <p class="text-nowrap d-inline">{{ __('dashboard/admins.admin-requests.apply_date') }}</p>
                    </th>
                    <th scope="col" class="border-0">
                        <p class="text-nowrap d-inline">{{ __('dashboard/admins.admin-general.email') }}</p>
                    </th>
                    <th scope="col" class="border-0">
                        <p class="text-nowrap d-inline">{{ __('dashboard/admins.admin-general.action') }}</p>
                    </th>
                </tr>
            </thead>

            <!-- Table body START -->
            <tbody class="border-top-0">
                @foreach ($pendingAdmins as $admin)
                    <!-- Table row -->
                    <tr>
                        <!-- Table data -->
                        <td>
                            <div class="d-flex align-items-center position-relative">
                                <!-- Image -->
                                <div class="avatar avatar-md">
                                    <img referrerpolicy="no-referrer" src="{{ avatar_url($admin, 'dashboard') }}"
                                        class="rounded-circle" alt="avatar">
                                </div>
                                <div class="mb-0 ms-2">
                                    <!-- Title -->
                                    <h6 class="mb-0"><a href="{{ route('admin.details', $admin) }}"
                                            class="stretched-link">{{ $admin->f_name . ' ' . $admin->l_name }}</a></h6>
                                </div>
                            </div>
                        </td>
                        <!-- Table data -->
                        <td>{{ $admin->created_at->toDateString() }}</td>
                        <!-- Table data -->
                        <td>{{ $admin->email }}</td>
                        <!-- Table data -->
                        <td>
                            <div class="d-flex gap-2 align-items-center">
                                <button data-bs-toggle="modal" data-bs-target="#generalModal"
                                    data-x-id="{{ $admin->id }}" data-x-submit="accept"
                                    data-message-modal="{{ __('dashboard/admins.admin-requests.accept_message') }}"
                                    data-header-modal="{{ __('dashboard/admins.admin-requests.accept_header') }}"
                                    data-btn-class-modal="btn-success" data-btn-class-rem-modal="btn-danger"
                                    data-btn-content-modal="{{ __('dashboard/buttons.accept_btn') }}"
                                    data-accept="true" data-x-name="{{ $admin->f_name . ' ' . $admin->l_name }}"
                                    data-bs-placement="top"
                                    class="btn btn-sm btn-success-soft btn-render-modal me-1 mb-1 mb-lg-0 btn-admin-management">
                                    {{ __('dashboard/buttons.accept_btn') }}
                                </button>
                                <button data-bs-toggle="modal" data-bs-target="#generalModal"
                                    data-x-id="{{ $admin->id }}" data-x-submit="reject"
                                    data-message-modal="{{ __('dashboard/admins.admin-requests.reject_message') }}"
                                    data-header-modal="{{ __('dashboard/admins.admin-requests.reject_header') }}"
                                    data-btn-class-modal="btn-danger" data-btn-class-rem-modal="btn-success"
                                    data-btn-content-modal="{{ __('dashboard/buttons.reject_btn') }}"
                                    data-reject="false" data-x-name="{{ $admin->f_name . ' ' . $admin->l_name }}"
                                    data-bs-placement="top"
                                    class="btn btn-sm btn-secondary-soft me-1 btn-render-modal mb-1 mb-lg-0 btn-admin-management">
                                    {{ __('dashboard/buttons.reject_btn') }}
                                </button>

                                <a href="{{ route('admin.details', $admin) }}"
                                    class="btn btn-sm btn-primary-soft me-1 mb-0">
                                    {{ __('dashboard/buttons.view_app_btn') }}
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <!-- Table body END -->
        </table>

        <div @class(['board-message', 'd-none' => $pendingAdmins[0] != null])>
            <p class="h2">
                {{ __('dashboard/admins.admin-requests.no_admin') }}
            </p>
        </div>

    </div>
    <!-- Table END -->
</div>
<!-- Card Footer START -->
<div class="card-pagination p-3">
    <!-- Pagination START -->
    {{ $pendingAdmins->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom') }}
    <!-- Pagination END -->
</div>
<!-- Card Footer END -->
