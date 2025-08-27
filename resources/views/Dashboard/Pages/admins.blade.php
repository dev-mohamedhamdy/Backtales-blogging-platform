@extends('Dashboard.layout')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>

    <!-- =======================
    Author list START -->
    <section class="py-4">
        <div class="container">
        <!-- Author list title START -->
            <div class="row g-4 pb-4">
                <div class="col-12">
                    <div class="d-sm-flex justify-content-between align-items-center">
                        <h1 class="mb-sm-0 h2">Admins list</h1>			
                        <a href="#" class="btn btn-sm btn-primary mb-0"><i class="fas fa-plus me-2"></i>Add new Admin</a>
                    </div>
                </div>
            </div>
            <!-- Author list title START -->
            <div class="row g-4">
                <div class="col-12">
                    <!-- Card START -->
                    <div class="card border">
                        <!-- Card header START -->
                        <div class="card-header border-bottom p-3">
                            <!-- Search and select START -->
                            <div class="row g-3 align-items-center justify-content-between">
                                <!-- Search bar -->
                                <div class="col-md-8">
                                    <form class="rounded position-relative">
                                        <input class="form-control bg-transparent" type="search" placeholder="Search" aria-label="Search">
                                        <button class="btn bg-transparent border-0 px-2 py-0 position-absolute top-50 end-0 translate-middle-y" type="submit"><i class="fas fa-search fs-6 "></i></button>
                                    </form>
                                </div>
                            </div>
                            <!-- Search and select END -->
                        </div>
                        <!-- Card header END -->

                        <!-- Card body START -->
                        <div class="card-body p-3 pb-0">
                            <!-- Tabs content START -->
                            <div class="tab-content py-0 my-0">

                                <!-- Tabs content item START -->
                                <div class="tab-pane fade show active" id="nav-list-tab">
                                    <!-- Table START -->
                                    <div class="table-responsive border-0">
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
                                                <!-- Table row -->
                                                <tr>
                                                    <!-- Table data -->
                                                    <td>
                                                        <div class="d-flex align-items-center position-relative">
                                                            <!-- Image -->
                                                            <div class="avatar avatar-md">
                                                                <img src="{{ asset('assets/images/avatar/09.jpg') }}" class="rounded-circle" alt="">
                                                            </div>
                                                            <div class="mb-0 ms-2">
                                                                <!-- Title -->
                                                                <h6 class="mb-0"><a href="#" class="stretched-link">Lori Stevens</a></h6>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <!-- Table data -->
                                                    <td>Jan 22, 2022</td>
                                                    <!-- Table data -->
                                                    <td>alexandar@gmail.com</td>
                                                    <!-- Table data -->
                                                    <td>Writer</td>
                                                    <!-- Table data -->
                                                    <td>
                                                        <span class="badge bg-success bg-opacity-10 text-success mb-2">Active</span>
                                                    </td>
                                                    <!-- Table data -->
                                                    <td>
                                                        <div class="d-flex gap-2 align-items-center">
                                                            <a href="dashboard-post-edit.html" class="btn btn-light btn-round mb-0" data-bs-placement="top" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                                            <button class="btn btn-light btn-round mb-0" data-bs-toggle="modal" data-bs-target="#deleteAdminModal" data-admin-id="10" data-admin-name="Lori Stevens" data-bs-placement="top" title="Delete"><i class="bi bi-trash"></i></button>
                                                            <label class="switch">
                                                            <input type="checkbox">
                                                            <span class="slider"></span>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>

                                                <!-- Table row -->
                                                <tr>
                                                    <!-- Table data -->
                                                    <td>
                                                        <div class="d-flex align-items-center position-relative">
                                                            <!-- Image -->
                                                            <div class="avatar avatar-md">
                                                                <img src="{{ asset('assets/images/avatar/07.jpg') }}" class="rounded-circle" alt="">
                                                            </div>
                                                            <div class="mb-0 ms-2">
                                                                <!-- Title -->
                                                                <h6 class="mb-0"><a href="#" class="stretched-link">Samuel Bishop</a></h6>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <!-- Table data -->
                                                    <td>Mar 17 2022</td>
                                                    <!-- Table data -->
                                                    <td>almalawe@gmail.com</td>
                                                    <!-- Table data -->
                                                    <td>Admin</td>
                                                    <!-- Table data -->
                                                    <td>
                                                        <span class="badge bg-danger bg-opacity-10 text-danger mb-2">Suspended</span>
                                                    </td>
                                                    <!-- Table data -->
                                                    <td>
                                                        <div class="d-flex gap-2 align-items-center">
                                                            <a href="dashboard-post-edit.html" class="btn btn-light btn-round mb-0" data-bs-placement="top" title="Edit"><i class="bi bi-pencil-square"></i></a>
                                                            <button class="btn btn-light btn-round mb-0" data-bs-toggle="modal" data-bs-target="#deleteAdminModal" data-admin-id="11" data-admin-name="Samuel Bishop" data-bs-placement="top" title="Delete"><i class="bi bi-trash"></i></button>
                                                            <label class="switch">
                                                            <input type="checkbox">
                                                            <span class="slider"></span>
                                                            </label>
                                                        </div>
                                                    </td>
                                                </tr>

                                            </tbody>
                                            <!-- Table body END -->
                                        </table>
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
                            <div class="d-sm-flex justify-content-sm-between align-items-sm-center">
                                <!-- Content -->
                                <p class="mb-sm-0 text-center text-sm-start">Showing 1 to 8 of 20 entries</p>
                                <!-- Pagination -->
                                <nav class="mb-sm-0 d-flex justify-content-center" aria-label="navigation">
                                    <ul class="pagination pagination-sm pagination-bordered mb-0">
                                        <li class="page-item disabled">
                                            <a class="page-link" href="#" tabindex="-1" aria-disabled="true">Prev</a>
                                        </li>
                                        <li class="page-item"><a class="page-link" href="#">1</a></li>
                                        <li class="page-item active"><a class="page-link" href="#">2</a></li>
                                        <li class="page-item disabled"><a class="page-link" href="#">..</a></li>
                                        <li class="page-item"><a class="page-link" href="#">15</a></li>
                                        <li class="page-item">
                                            <a class="page-link" href="#">Next</a>
                                        </li>
                                    </ul>
                                </nav>
                            </div>
                            <!-- Pagination END -->
                        </div>
                        <!-- Card Footer END -->
                    </div>
                    <!-- Card END -->
                </div>
                
                <div class="col-12">
                    <!-- Card START -->
                    <div class="card border">

                        <!-- Card header START -->
                        <div class="card-header border-bottom p-3">
                            <h5 class="mb-2 mb-sm-0">New requests</h5>
                        </div>
                        <!-- Card header END -->

                        <!-- Card body START -->
                        <div class="card-body p-3">
                            <!-- Table START -->
                            <div class="table-responsive border-0">
                                <table class="table align-middle p-4 mb-0 table-hover">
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
                                        <!-- Table row -->
                                        <tr>
                                            <!-- Table data -->
                                            <td>
                                                <div class="d-flex align-items-center position-relative">
                                                    <!-- Image -->
                                                    <div class="avatar avatar-md">
                                                        <img src="{{ asset('assets/images/avatar/04.jpg') }}" class="rounded-circle" alt="">
                                                    </div>
                                                    <div class="mb-0 ms-2">
                                                        <!-- Title -->
                                                        <h6 class="mb-0"><a href="#" class="stretched-link">Billy Vasquez</a></h6>
                                                    </div>
                                                </div>
                                            </td>
                                            <!-- Table data -->
                                            <td>Jan 22, 2022</td>
                                            <!-- Table data -->
                                            <td>anatoly@gmail.com</td>
                                            <!-- Table data -->
                                            <td>
                                                <div class="d-flex gap-2 align-items-center">
                                                    <a href="#" class="btn btn-sm btn-success-soft me-1 mb-1 mb-lg-0">Accept</a>
                                                    <a href="#" class="btn btn-sm btn-secondary-soft me-1 mb-1 mb-lg-0">Reject</a>
                                                    <a href="#" class="btn btn-sm btn-primary-soft me-1 mb-0">View App</a>
                                                </div>
                                            </td>
                                        </tr>
                                    </tbody>
                                    <!-- Table body END -->
                                </table>
                            </div>
                            <!-- Table END -->
                        </div>
                        <!-- Card body END -->
                    </div>
                    <!-- Card END -->
                </div>
            </div>
        </div>
    </section>
    <!-- =======================
    Author list END -->

    <!-- Start Model -->
    <div class="modal fade" id="deleteAdminModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title">Confirm deletion</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" onclick="this.blur();"></button>
        </div>
        <div class="modal-body">
            <p id="deleteAdminMessage"></p>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="this.blur();">cancel</button>
            <button type="button" class="btn btn-danger admin_delete">Delete</button>
        </div>
        </div>
    </div>
    </div>
    <!-- End Model -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
        
@endsection


@section('scripts')
    <!-- =======================
    JS libraries, plugins and custom scripts -->

    <!-- Bootstrap JS -->
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>

    <!-- Vendors -->
    <script src="{{ asset('assets/vendor/apexcharts/js/apexcharts.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/overlay-scrollbar/js/OverlayScrollbars.min.js') }}"></script>

    <!-- Template Functions -->
    <script src="{{ asset('assets/js/functions.js') }}"></script>
    <script src="{{ asset('assets/js/admins-list.js') }}"></script>
@endsection

