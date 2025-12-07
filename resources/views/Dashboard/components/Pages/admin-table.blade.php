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
                            <th scope="col" class="border-0" ><p class="text-nowrap d-inline">Admin</p></th>
                            <th scope="col" class="border-0" ><p class="text-nowrap d-inline">Join date</p></th>
                            <th scope="col" class="border-0" ><p class="text-nowrap d-inline">Email</p></th>
                            <th scope="col" class="border-0" ><p class="text-nowrap d-inline">Role</p></th>
                            <th scope="col" class="border-0" ><p class="text-nowrap d-inline">Status</p></th>
                            <th scope="col" class="border-0" ><p class="text-nowrap d-inline">Action</p></th>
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
                                                <img class="rounded-circle"
                                                    @if ($admin->profile->avatar != null)
                                                    src="{{ asset('storage/dashboard/assets/images/avatar/' . $admin->profile->avatar) }}" 
                                                    @else
                                                    src="{{ asset('assets/images/avatar/default/' . ($admin->profile->gender == 'male' ? 'male.jpg' : ($admin->profile->gender == 'female' ? 'female.jpg' : 'default-avatar.png'))) }}"
                                                    @endif
                                                alt="">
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
                            <td>{{ ucfirst($admin->role) }}</td>
                            <!-- Table data -->
                            <td>
                                <span id="status-title" class="badge {{ $admin->status == 'active'? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10  mb-2">{{ ucfirst($admin->status) }}</span>
                            </td>
                            <!-- Table data -->
                            <td>
                                <div class="d-flex gap-2 align-items-center">
                                    <a href="{{ route('admin.edit', $admin) }}" class="btn btn-light btn-round mb-0 {{ auth()->guard('admin')->user()->role != 'owner' && $admin->role == 'owner' ? 'disabled' : '' ; }}" data-bs-placement="top" title="Edit" ><i class="bi bi-pencil-square"></i></a>
                            
                                    <button class="btn btn-light btn-round mb-0"
                                        data-bs-toggle="modal" 
                                        @disabled(auth()->guard('admin')->user()->role != 'owner') 
                                        @disabled($admin->role == 'owner') 
                                        data-bs-target="#generalModal" 
                                        data-x-id="{{ $admin->id }}" 
                                        data-x-name="{{ $admin->f_name." ".$admin->l_name }}"
                                        data-message-modal="Are you sure you want to delete admin"
                                        data-header-modal="Delete admin"
                                        data-btn-class-modal="btn-danger"
                                        data-btn-class-rem-modal="btn-success"
                                        data-btn-content-modal="Delete" 
                                        data-bs-placement="top" 
                                        title="Delete"><i class="bi bi-trash btn-render-modal"></i>
                                    </button>

                                    <label class="switch">
                                    <input type="checkbox" id="update_status" data-x-id={{ $admin->id }} @checked($admin->status == 'active') @disabled($admin->role == 'owner' || auth()->guard('admin')->user()->role != 'owner') >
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
                    <p class="h2">
                        There is no admin with this information.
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
<div class="card-pagination p-3 ">
    <!-- Pagination START -->
    {{ $activeAdmins->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom') }}

    <!-- Pagination END -->
</div>
<!-- Card Footer END -->