@php
    $categoriesLevels = categories_levels()
@endphp
<div class="table-responsive border-0 ">
    <div class="table-height">
        <table class="table align-middle p-4 mb-0 table-hover table-shrink ">
            <!-- Table head -->
            <thead class="table-dark">
                <tr>
                <th scope="col" class="border-0 rounded-start">Post Name</th>
                <th scope="col" class="border-0">Author Name</th>
                <th scope="col" class="border-0">Published Date</th>
                <th scope="col" class="border-0">Category</th>
                <th scope="col" class="border-0">Status</th>
                <th scope="col" class="border-0 rounded-end">Action</th>
                </tr>
            </thead>
            <!-- Table body START -->
            <tbody class="border-top-0">
                @foreach ($posts as $post)                            
                    <!-- Table item -->
                    <tr>
                        <!-- Table data -->
                        <td>
                            <h6 class="course-title mt-2 mt-md-0 mb-0"><a href="{{ route('post.single', $post) }}">{{ $post->title }}</a></h6>
                        </td>
                        <!-- Table data -->
                        <td>
                            <h6 class="mb-0"><a href="{{ route('admin.details', $post->admin) }}">{{ $post->admin->f_name." ".$post->admin->l_name }}</a></h6>
                        </td>
                        <!-- Table data -->
                        <td>{{ date('d M Y', strtotime($post->created_at->toDateString())) }}</td>
                        <!-- Table data -->
                        <td>
                            <a href="{{ route('category.single', $post->category) }}" @class(['badge mb-2', 
                                'text-bg-info' => $categoriesLevels[$post->category->name] == 1,
                                'bg-primary' => $categoriesLevels[$post->category->name] == 2,
                                'text-bg-success' => $categoriesLevels[$post->category->name] == 3,
                                'text-bg-warning' => $categoriesLevels[$post->category->name] == 4,
                                'text-bg-danger' => $categoriesLevels[$post->category->name] == 5,
                            ])><i class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}</a>
                        </td>
                        <!-- Table data -->
                        <td>
                            <span class="badge bg-opacity-10 mb-2 {{ $post->status == 'live' ? 'bg-success text-success' : 'bg-warning text-warning' }}">{{ ucfirst($post->status) }}</span>
                        </td>
                        <!-- Table data -->
                        <td>
                            <div class="d-flex gap-2">
                            <button 
                                class="btn btn-light btn-round mb-0"
                                data-bs-toggle="modal" 
                                @disabled(auth()->guard('admin')->user()->role != 'owner' && auth()->guard('admin')->user()->id != $post->admin_id)
                                data-bs-target="#generalModal" 
                                data-x-id="{{ $post->id }}" 
                                data-x-name="{{ $post->title }}"
                                data-message-modal="Are you sure about the decision to delete the post titled "
                                data-header-modal="Delete Post"
                                data-btn-class-modal="btn-danger"
                                data-btn-class-rem-modal="btn-success"
                                data-btn-content-modal="Delete" 
                                data-bs-placement="top" 
                                ><i class="bi bi-trash"></i>
                            </button>
                            <a href="{{ route('post.edit', $post) }}" class="btn btn-light btn-round mb-0 {{ auth()->guard('admin')->user()->role != 'owner' && $post->admin_id != auth()->guard('admin')->user()->id ? 'disabled' : '' }}"  data-bs-placement="top" title="Edit"><i class="bi bi-pencil-square"></i></a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <!-- Table body END -->
        </table>
        <div @class(['board-message', 'd-none' => $posts[0] != null])>
            <p class="h2">
                There are no posts here.
            </p>
        </div>
    </div>
</div>
<!-- Post list table END -->
<div class="card-pagination p-3 ">
    <!-- Pagination START -->
    {{ $posts->onEachSide(0)->links('vendor.pagination.bootstrap-5-custom') }}
    <!-- Pagination END -->
</div>