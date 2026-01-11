@extends('Dashboard.layout')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- ======================= Inner intro START -->
        <section class="pt-4">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9 mx-auto text-center py-5">
                        <span>Search results for</span>
                        <h2 class="display-5">{{ $_GET['search'] }}</h2>
                        <span class="lead">{{ $results->count() }} result found</span>
                    </div>
                </div>
            </div>
        </section>
        <!-- =======================
        Inner intro END -->

        <!-- =======================
        Main content START -->
        <section class="position-relative pt-0">
            @php
                $categoriesLevels = categories_levels();
            @endphp
            <div class="container">
                <div class="row">
                    <!-- Main Post START -->
                    <div class="col-lg-9 mx-auto">
                        @if ($results->filter(fn($result) => class_basename(get_class($result)) == 'Post')->isNotEmpty())
                        <!-- Posts Result START -->
                        <div class="card border rounded-3 p-3 mb-3">
                            <p class="h2">Posts</p>
                            <!-- Post list table START -->
                            <div class="table-responsive border-0">
                                <table class="table align-middle p-4 mb-0 table-hover table-shrink">
                                    <!-- Table head -->
                                    <thead class="table-dark">
                                        <tr>
                                            <th scope="col" class="border-0 rounded-start">Post Name</th>
                                            <th scope="col" class="border-0">Author Name</th>
                                            <th scope="col" class="border-0">Published Date</th>
                                            <th scope="col" class="border-0">Category</th>
                                            <th scope="col" class="border-0">Status</th>
                                        </tr>
                                    </thead>

                                    <!-- Table body START -->
                                    <tbody class="border-top-0">
                                        @foreach ($results as $post)
                                            @if (class_basename(get_class($post)) == 'Post')
                                                <!-- Table item -->
                                                <tr>
                                                    <!-- Table data -->
                                                    <td>
                                                        <h6 class="course-title mt-2 mt-md-0 mb-0"><a
                                                                href="{{ route('post.single', $post) }}">{{ $post->title }}</a>
                                                        </h6>
                                                    </td>
                                                    <!-- Table data -->
                                                    <td>
                                                        <h6 class="mb-0"><a
                                                                href="{{ route('admin.details', $post->admin) }}">{{ $post->admin->f_name . ' ' . $post->admin->l_name }}</a>
                                                        </h6>
                                                    </td>
                                                    <!-- Table data -->
                                                    <td>{{ date('d M Y', strtotime($post->created_at->toDateString())) }}
                                                    </td>
                                                    <!-- Table data -->
                                                    <td>
                                                        <a href="{{ route('category.single', $post->category) }}"
                                                            @class([
                                                                'badge text-bg-warning mb-2',
                                                                'text-bg-info' => $categoriesLevels[$post->category->name] == 1,
                                                                'bg-primary' => $categoriesLevels[$post->category->name] == 2,
                                                                'text-bg-success' => $categoriesLevels[$post->category->name] == 3,
                                                                'text-bg-warning' => $categoriesLevels[$post->category->name] == 4,
                                                                'text-bg-danger' => $categoriesLevels[$post->category->name] == 5,
                                                            ])><i
                                                                class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}</a>
                                                    </td>
                                                    <!-- Table data -->
                                                    <td>
                                                        <span
                                                            class="badge bg-success bg-opacity-10 text-success mb-2">{{ $post->status }}</span>
                                                    </td>
                                                </tr>
                                            @endif
                                        @endforeach
                                    </tbody>
                                    <!-- Table body END -->
                                </table>
                            </div>
                            <!-- Post list table END -->
                        </div>
                        <!-- Posts Result END -->
                        @endif

                        @if ($results->filter(fn($result) => class_basename(get_class($result)) == 'Category')->isNotEmpty())
                        <!-- Categories Result START -->
                        <div class="card border rounded-3 p-3 mb-3">
                            <div class="row g-4">
                            <p class="h2">Categories</p>
                                @foreach ($results as $category)
                                @if (class_basename(get_class($category)) == 'Category')
                                <div class="col-md-6 col-xl-4">
                                    <!-- Category item START -->
                                    <div class="card border h-100">
                                        <!-- Card header -->
                                        <div class="card-header border-bottom p-0 overflow-hidden" style="background-image:url({{ asset('storage/dashboard/assets/images/categories/'. $category->image) }}); background-position: center left; background-size: cover;">
                                            <div class="bg-dark-overlay-4 p-4" >
                                                <h3 class="mb-0 ms-3 text-white">{{ $category->name }}</h3>
                                            </div>
                                        </div>
                    
                                        <!-- Card body START -->
                                        <div class="card-body p-3">
                                            <p>{{ $category->description }}</p>
                    
                                            <!-- Followers and Post -->
                                            <div class="d-flex justify-content-between">
                                                <!-- Total post -->
                                                <div>
                                                    <h5 class="mb-0">{{ $category->posts->count() }}</h5>
                                                    <h6 class="mb-0 fw-light">Total posts</h6>
                                                </div>
                    
                                                <!-- Avatar group -->
                                                @if (count($category->posts) != 0)
                                                <ul class="avatar-group mb-0">
                                                    @foreach ($category->posts->unique('admin_id')->take(3) as $post)
                                                        <li class="avatar avatar-xs">
                                                            <img
                                                            src="{{ avatar_url($post->admin, 'dashboard') }}"
                                                            class="avatar-img rounded-circle"
                                                            alt="avatar">
                                                        </li>
                                                    @endforeach

                                                    <li class="avatar avatar-xs">
                                                        <div class="avatar-img rounded-circle bg-primary"><i class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i></div>
                                                    </li>
                                                </ul>
                                                @else									
                                                <ul class="avatar-group mb-0">
                                                    <li class="avatar avatar-xs">
                                                        <div class="avatar-img rounded-circle bg-primary"><i class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i></div>
                                                    </li>
                                                    <li class="avatar avatar-xs">
                                                        <div class="avatar-img rounded-circle bg-primary"><i class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i></div>
                                                    </li>
                                                    <li class="avatar avatar-xs">
                                                        <div class="avatar-img rounded-circle bg-primary"><i class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i></div>
                                                    </li>
                                                    <li class="avatar avatar-xs">
                                                        <div class="avatar-img rounded-circle bg-primary"><i class="fas fa-plus text-white position-absolute top-50 start-50 translate-middle"></i></div>
                                                    </li>
                                                </ul>
                                                @endif		
                                            </div>
                                        </div>
                                        <!-- Card body END -->
                    
                                        <!-- Card footer -->
                                        <div class="card-footer border-top text-center p-3">
                                            <a href="{{ route('category.single', $category) }}" class="btn btn-primary-soft w-100 mb-0">View posts</a>
                                        </div>
                                        </div>
                                    </div>
                                    <!-- Category item END -->
                                </div>
                                @endif
                            @endforeach
                        </div>
                        <!-- Categories Result END -->
                        @endif

                        @if ($results->filter(fn($result) => class_basename(get_class($result)) == 'Admin')->isNotEmpty())
                        <!-- Admins Result START -->
                        <div class="card border rounded-3 p-3 mb-3">
                            <p class="h2">Admins</p>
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
                                                        <th scope="col" class="border-0">
                                                            <p class="text-nowrap d-inline">Admin</p>
                                                        </th>
                                                        <th scope="col" class="border-0">
                                                            <p class="text-nowrap d-inline">Join date</p>
                                                        </th>
                                                        <th scope="col" class="border-0">
                                                            <p class="text-nowrap d-inline">Email</p>
                                                        </th>
                                                        <th scope="col" class="border-0">
                                                            <p class="text-nowrap d-inline">Role</p>
                                                        </th>
                                                        <th scope="col" class="border-0">
                                                            <p class="text-nowrap d-inline">Status</p>
                                                        </th>
                                                    </tr>
                                                </thead>

                                                <!-- Table body START -->
                                                <tbody class="border-top-0">
                                                    @foreach ($results as $admin)
                                                        @if (class_basename(get_class($admin)) == 'Admin')    
                                                        <!-- Table row -->
                                                        <tr>
                                                            <!-- Table data -->
                                                            <td>
                                                                <div class="d-flex align-items-center position-relative">
                                                                    <!-- Image -->
                                                                    <div class="avatar avatar-md">
                                                                        <img src="{{ avatar_url($admin, 'dashboard') }}"
                                                                            class="rounded-circle" alt="">
                                                                    </div>
                                                                    <div class="mb-0 ms-2">
                                                                        <!-- Title -->
                                                                        <h6 class="mb-0"><a href="{{ route('admin.details', $admin) }}"
                                                                                class="stretched-link">{{ $admin->f_name.' '.$admin->l_name }}</a></h6>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <!-- Table data -->
                                                            <td>{{ date("d M Y", strtotime($admin->created_at->toDateString())) }}</td>
                                                            <!-- Table data -->
                                                            <td>{{ $admin->email }}</td>
                                                            <!-- Table data -->
                                                            <td>{{ ucfirst($admin->role) }}</td>
                                                            <!-- Table data -->
                                                            <td>
                                                                <span id="status-title" class="badge {{ $admin->status == 'active'? 'bg-success text-success' : 'bg-danger text-danger' }} bg-opacity-10  mb-2">{{ ucfirst($admin->status) }}</span>                                                            </td>
                                                            </td>
                                                        </tr>
                                                        @endif
                                                    @endforeach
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
                        </div>
                        <!-- Admins Result END -->
                        @endif

                        @if ($results->filter(fn($result) => class_basename(get_class($result)) == 'User')->isNotEmpty())
                        <!-- Users Result START -->
                        <div class="card border rounded-3 p-3 mb-3">
                            <p class="h2">Users</p>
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
                                                        <th scope="col" class="border-0">
                                                            <p class="text-nowrap d-inline">User</p>
                                                        </th>
                                                        <th scope="col" class="border-0">
                                                            <p class="text-nowrap d-inline">Join date</p>
                                                        </th>
                                                        <th scope="col" class="border-0">
                                                            <p class="text-nowrap d-inline">Email</p>
                                                        </th>
                                                        <th scope="col" class="border-0">
                                                            <p class="text-nowrap d-inline">Reports</p>
                                                        </th>
                                                    </tr>
                                                </thead>

                                                <!-- Table body START -->
                                                <tbody class="border-top-0">
                                                    @foreach ($results as $user)
                                                        @if (class_basename(get_class($user)) == 'User')
                                                        <!-- Table row -->
                                                        <tr>
                                                            <!-- Table data -->
                                                            <td>
                                                                <div class="d-flex align-items-center position-relative">
                                                                    <!-- Image -->
                                                                    <div class="avatar avatar-md">
                                                                        <img src="{{ avatar_url($user, 'web') }}"
                                                                            class="rounded-circle" alt="">
                                                                    </div>
                                                                    <div class="mb-0 ms-2">
                                                                        <!-- Title -->
                                                                        <h6 class="mb-0"><a href="{{ route('user.details', $user) }}" class="stretched-link">{{ $user->f_name.' '.$user->l_name }}</a></h6>
                                                                    </div>
                                                                </div>
                                                            </td>
                                                            <!-- Table data -->
                                                            <td>{{ date("d M Y", strtotime($user->created_at->toDateString())) }}</td>
                                                            <!-- Table data -->
                                                            <td>{{ $user->email }}</td>
                                                            <!-- Table data -->
                                                            <td>0</td>
                                                        </tr>
                                                        @endif
                                                    @endforeach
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
                        </div>
                        <!-- Users Result END -->
                        @endif
                    </div>
                    <div class="col-lg-12 mx-auto">
                        <div @class(['board-message mt-0', 'd-none' => count($results) > 0])>
                            <p class="h2">
                                No search results were found in this data.
                            </p>
                        </div>
                    </div>
                    <!-- Main Post END -->
                </div> <!-- Row end -->
            </div>
        </section>
        <!-- ======================= Main content END -->
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection


@section('scripts')
    <!-- =======================
        JS libraries, plugins and custom scripts -->
    <!-- Bootstrap JS -->
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
@endsection
