<!-- Card body START -->
<div class="card-body p-3 pb-0">
    <!-- Tabs content START -->
    <div class="tab-content py-0 my-0">

        <!-- Tabs content item START -->
        <div class="tab-pane fade show active" id="nav-list-tab">
            <!-- Table START -->
            <div class="table-responsive border-0 admin-table" id="adminsTableContainer">
                <table class="table align-middle p-4 mb-0 table-hover">
                    <!-- Table head -->
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">
                                    {{ __('dashboard/admins.admin-general.admin') }}
                                </p>
                            </th>

                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">
                                    {{ __('dashboard/admins.admin-list.join_date') }}
                                </p>
                            </th>

                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">
                                    {{ __('dashboard/admins.admin-general.email') }}
                                </p>
                            </th>

                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">
                                    {{ __('dashboard/admins.admin-list.role') }}
                                </p>
                            </th>

                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">
                                    {{ __('dashboard/admins.admin-list.status') }}
                                </p>
                            </th>

                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">
                                    {{ __('dashboard/admins.admin-general.action') }}
                                </p>
                            </th>
                        </tr>
                    </thead>

                    <!-- Table body START -->
                    <tbody class="border-top-0">
                        @foreach ($activeAdmins as $admin)
                            <!-- Table row -->
                            <tr>
                                <!-- Table data -->
                                <td>
                                    <div class="d-flex align-items-center position-relative">
                                        <!-- Image -->
                                        <div class="avatar avatar-md">
                                            <img referrerpolicy="no-referrer"
                                                src="{{ avatar_url($admin, 'dashboard') }}" class="rounded-circle"
                                                alt="avatar">
                                        </div>
                                        <div class="mb-0 ms-2">
                                            <!-- Title -->
                                            <h6 class="mb-0"><a href="{{ route('admin.details', $admin) }}"
                                                    class="stretched-link">{{ $admin->f_name . ' ' . $admin->l_name }}</a>
                                            </h6>
                                        </div>
                                    </div>
                                </td>
                                <!-- Table data -->
                                <td>{{ $admin->created_at->toDateString() }}</td>
                                <!-- Table data -->
                                <td>{{ $admin->email }}</td>
                                <!-- Table data -->
                                <td>{{ __('dashboard/admins.admin-roles.' . $admin->role) }}</td>
                                <!-- Table data -->
                                <td>
                                    <span id="status-title"
                                        class="badge {{ $admin->status == 'active' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10  mb-2">{{ $admin->status == 'active' ? __('dashboard/admins.admin-list.active') : __('dashboard/admins.admin-list.suspended') }}</span>
                                </td>
                                <!-- Table data -->
                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <a href="{{ route('admin.edit', $admin) }}"
                                            class="btn btn-light btn-round mb-0 {{ auth()->guard('admin')->user()->role != 'owner' && $admin->role == 'owner' ? 'disabled' : '' }}"
                                            data-bs-placement="top"
                                            title="{{ __('dashboard/admins.admin-list.edit') }}"><i
                                                class="bi bi-pencil-square"></i></a>

                                        <button class="btn btn-light btn-round mb-0" data-bs-toggle="modal"
                                            @disabled(!auth()->guard('admin')->user()->can('owner.access') || $admin->role == 'owner') data-bs-target="#generalModal"
                                            data-x-id="{{ $admin->id }}"
                                            data-x-name="{{ $admin->f_name . ' ' . $admin->l_name }}"
                                            data-message-modal="{{ __('dashboard/admins.admin-list.delete_message') }}"
                                            data-header-modal="{{ __('dashboard/admins.admin-list.delete_header') }}"
                                            data-btn-class-modal="btn-danger" data-btn-class-rem-modal="btn-success"
                                            data-btn-content-modal="{{ __('dashboard/admins.admin-list.delete_btn') }}"
                                            data-bs-placement="top"
                                            title="{{ __('dashboard/admins.admin-list.delete_btn') }}">
                                            <i class="bi bi-trash btn-render-modal"></i>
                                        </button>


                                        <label class="switch">
                                            <input type="checkbox" id="update_status" data-x-id={{ $admin->id }}
                                                @checked($admin->status == 'active') @disabled(!auth()->guard('admin')->user()->can('owner.access') || $admin->role == 'owner')>
                                            <span class="slider"></span>
                                        </label>
                                    </div>
                                </td>
                            </tr>
                        @endforeach


                    </tbody>
                    <!-- Table body END -->
                </table>
                <div @class(['board-message', 'd-none' => $activeAdmins[0] != null])>
                    <p class="h2"> {{ __('dashboard/admins.admin-list.no_admin_found') }} </p>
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
<div class="card-pagination p-3 ">
    <!-- Pagination START -->
    {{ $activeAdmins->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom') }}

    <!-- Pagination END -->
</div>
<!-- Card Footer END -->
