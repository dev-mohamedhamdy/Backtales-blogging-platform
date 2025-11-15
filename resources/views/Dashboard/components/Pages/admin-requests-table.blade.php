<!-- Card body START -->
<div class="card-body p-3">
    <!-- Table START -->
    <div class="table-responsive border-0 admin-table">
        <table class="table align-middle p-4 mb-0 table-hover" >
            <!-- Table head -->
            <thead class="table-dark">
                <tr>
                    <th scope="col" class="border-0 rounded-start"><p class="text-nowrap d-inline">Admin</p></th>
                    <th scope="col" class="border-0" ><p class="text-nowrap d-inline">Apply date</p></th>
                    <th scope="col" class="border-0" ><p class="text-nowrap d-inline">Email</p></th>
                    <th scope="col" class="border-0" ><p class="text-nowrap d-inline">Action</p></th>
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
                                <img src="{{ asset('assets/images/avatar/default/' . ($admin->profile->gender == 'male' ? 'male.jpg' : ($admin->profile->gender == 'female' ? 'female.jpg' : 'default-avatar.png'))) }}" class="rounded-circle" alt="">
                            </div>
                            <div class="mb-0 ms-2">
                                <!-- Title -->
                                <h6 class="mb-0"><a href="{{ route('admin.details', $admin) }}" class="stretched-link">{{ $admin->f_name." ".$admin->l_name }}</a></h6>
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
                                data-admin-id="{{ $admin->id }}"
                                data-message-modal="Are you sure you added admin"
                                data-header-modal="Accept admin"
                                data-btn-class-modal="btn-success"
                                data-btn-class-rem-modal="btn-danger"
                                data-btn-content-modal="Accept"
                                data-accept = "true"
                                data-admin-name="{{ $admin->f_name." ".$admin->l_name }}" 
                                data-bs-placement="top" 
                                class="btn btn-sm btn-success-soft btn-render-modal me-1 mb-1 mb-lg-0 btn-admin-management">Accept
                            </button>
                            <button data-bs-toggle="modal" data-bs-target="#generalModal" 
                                data-admin-id="{{ $admin->id }}"
                                data-message-modal="Are you sure you're rejecting admin"
                                data-header-modal="Reject admin"
                                data-btn-class-modal="btn-danger"
                                data-btn-class-rem-modal="btn-success"
                                data-btn-content-modal="Reject"
                                data-reject="false"
                                data-admin-name="{{ $admin->f_name." ".$admin->l_name }}" 
                                data-bs-placement="top" 
                                class="btn btn-sm btn-secondary-soft me-1 btn-render-modal mb-1 mb-lg-0 btn-admin-management">Reject
                            </button>
                            <a href="{{ route('admin.details', $admin) }}" class="btn btn-sm btn-primary-soft me-1 mb-0">View App</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
            <!-- Table body END -->
        </table>

        <div @class(['board-message', 'd-none' => $pendingAdmins[0] != null])>
            <p class="h2">
                No administraitive requests yet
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