<!-- Card body START -->
<div class="card-body p-3 pb-0">
    <!-- Tabs content START -->
    <div class="tab-content py-0 my-0">
        <!-- Tabs content item START -->
        <div class="tab-pane fade show active" id="nav-list-tab">
            <!-- Table START -->
            <div class="table-responsive border-0 table-height" id="usersTableContainer">
                <table class="table align-middle p-4 mb-0 table-hover">
                    <!-- Table head -->
                    <thead class="table-dark">
                        <tr>
                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">{{ __('dashboard/users.user-list.user') }}</p>
                            </th>
                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">{{ __('dashboard/users.user-list.join_date') }}</p>
                            </th>
                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">{{ __('dashboard/users.user-list.email') }}</p>
                            </th>
                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">{{ __('dashboard/users.user-list.reports') }}</p>
                            </th>
                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">{{ __('dashboard/users.user-list.status') }}</p>
                            </th>
                            <th scope="col" class="border-0">
                                <p class="text-nowrap d-inline">{{ __('dashboard/users.user-list.action') }}</p>
                            </th>
                        </tr>
                    </thead>

                    <!-- Table body START -->
                    <tbody class="border-top-0">
                        @foreach ($users as $user)
                            <!-- Table row -->
                            <tr>
                                <!-- Table data -->
                                <td>
                                    <div class="d-flex align-items-center position-relative">
                                        <!-- Image -->
                                        <div class="avatar avatar-md">
                                            <img referrerpolicy="no-referrer" src="{{ avatar_url($user, 'web') }}"
                                                class="rounded-circle"
                                                alt="{{ __('dashboard/users.user-list.avatar_alt') }}">
                                        </div>
                                        <div class="mb-0 ms-2">
                                            <!-- Title -->
                                            <h6 class="mb-0">
                                                <a href="{{ route('user.details', $user) }}" class="stretched-link">
                                                    {{ $user->f_name . ' ' . $user->l_name }}
                                                </a>
                                            </h6>
                                        </div>
                                    </div>
                                </td>
                                <!-- Table data -->
                                <td>
                                    {{ request()->is('en/dashboard/*')
                                        ? \Carbon\Carbon::parse($user->created_at)->format('d M Y')
                                        : \Carbon\Carbon::parse($user->created_at)->translatedFormat('d M Y') }}
                                </td>
                                <!-- Table data -->
                                <td>{{ $user->email }}</td>
                                <!-- Table data -->
                                <td>{{ $user->reports_count }}</td>
                                <!-- Table data -->
                                <td>
                                    <span id="status-title"
                                        class="badge {{ $user->status == 'unban' ? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10 mb-2">
                                        {{ __('dashboard/users.user-list.user_status.' . $user->status) }}
                                    </span>
                                </td>
                                <!-- Table data -->
                                <td>
                                    <div class="d-flex gap-2 align-items-center">
                                        <button class="btn btn-light btn-round mb-0" id="update-status"
                                            data-x-id="{{ $user->id }}" data-x-status="{{ $user->status }}"
                                            data-bs-placement="top"
                                            title="{{ $user->status == 'ban' ? __('dashboard/users.user-list.unban') : __('dashboard/users.user-list.ban') }}">
                                            <i class="bi {{ $user->status == 'ban' ? 'text-danger bi-ban-fill' : 'bi-slash-circle' }}"
                                                id="status-icon"></i>
                                        </button>

                                        <button class="btn btn-light btn-round mb-0" data-bs-toggle="modal"
                                            data-bs-target="#generalModal" data-x-id="{{ $user->id }}"
                                            data-x-name="{{ $user->f_name . ' ' . $user->l_name }}"
                                            data-message-modal="{{ __('dashboard/users.user-list.delete_confirm_message') }}"
                                            data-header-modal="{{ __('dashboard/users.user-list.delete_user') }}"
                                            data-btn-class-modal="btn-danger" data-btn-class-rem-modal="btn-success"
                                            data-btn-content-modal="{{ __('dashboard/buttons.delete_btn') }}"
                                            data-bs-placement="top" title="{{ __('dashboard/buttons.delete_btn') }}">
                                            <i class="bi bi-trash btn-render-modal"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                    <!-- Table body END -->
                </table>

                <div @class(['board-message', 'd-none' => $users[0] != null])>
                    <p class="h2">
                        {{ __('dashboard/users.user-list.no_users') }}
                    </p>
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
<div class="card-footer card-pagination p-3">
    <!-- Pagination START -->
    {{ $users->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom') }}
    <!-- Pagination END -->
</div>
<!-- Card Footer END -->
