@php
    $categoriesLevels = categories_levels()
@endphp
<div class="table-responsive border-0 ">
    <div class="table-height">
        <table class="table align-middle p-4 mb-0 table-hover table-shrink ">
            <!-- Table head -->
            <thead class="table-dark">
                <tr>
                    <th scope="col" class="border-0 rounded-start">{{ __('dashboard/posts.post-list.post_name') }}</th>
                    <th scope="col" class="border-0">{{ __('dashboard/posts.post-list.author_name') }}</th>
                    <th scope="col" class="border-0">{{ __('dashboard/posts.post-list.published_date') }}</th>
                    <th scope="col" class="border-0">{{ __('dashboard/posts.post-list.category') }}</th>
                    <th scope="col" class="border-0">{{ __('dashboard/posts.post-list.status') }}</th>
                    <th scope="col" class="border-0 rounded-end">{{ __('dashboard/posts.post-list.action') }}</th>
                </tr>
            </thead>
            <!-- Table body START -->
            <tbody class="border-top-0">
                @foreach ($posts as $post)                            
                    <!-- Table item -->
                    <tr>
                        <!-- Table data -->
                        <td>
                            <h6 class="course-title mt-2 mt-md-0 mb-0">
                                <a href="{{ route('post.single', $post) }}">{{ $post->title }}</a>
                            </h6>
                        </td>
                        <td>
                            <h6 class="mb-0">
                                <a href="{{ route('admin.details', $post->admin) }}">{{ $post->admin->f_name." ".$post->admin->l_name }}</a>
                            </h6>
                        </td>
                        <td>
                            {{ 
                                request()->is('en/dashboard/*') 
                                ? \Carbon\Carbon::parse($post->created_at)->format('d M Y') 
                                : \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M Y') 
                            }}
                        </td>
                        <td>
                            <a href="{{ route('category.single', $post->category) }}" 
                               @class(['badge mb-2', 
                                'text-bg-info' => $categoriesLevels[$post->category->name] == 1,
                                'bg-primary' => $categoriesLevels[$post->category->name] == 2,
                                'text-bg-success' => $categoriesLevels[$post->category->name] == 3,
                                'text-bg-warning' => $categoriesLevels[$post->category->name] == 4,
                                'text-bg-danger' => $categoriesLevels[$post->category->name] == 5,
                            ])>
                                <i class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}
                            </a>
                        </td>
                        <td>
                            <span class="badge bg-opacity-10 mb-2 {{ $post->status == 'live' ? 'bg-success text-success' : 'bg-warning text-warning' }}">
                                {{ __( 'dashboard/posts.post-list.post-status.' . $post->status ) }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <button 
                                    class="btn btn-light btn-round mb-0"
                                    data-bs-toggle="modal" 
                                    @disabled(! auth()->guard('admin')->user()->can('post.actions', $post))
                                    data-bs-target="#generalModal" 
                                    data-x-id="{{ $post->id }}" 
                                    data-x-name="{{ $post->title }}"
                                    data-message-modal="{{ __('dashboard/posts.post-list.delete_message') }} "
                                    data-header-modal="{{ __('dashboard/posts.post-list.delete_header') }}"
                                    data-btn-class-modal="btn-danger"
                                    data-btn-class-rem-modal="btn-success"
                                    data-btn-content-modal="{{ __('dashboard/buttons.delete_btn') }}" 
                                    data-bs-placement="top" 
                                    title="{{ __('dashboard/posts.post-list.delete') }}"
                                ><i class="bi bi-trash"></i>
                                </button>
                                <a href="{{ route('post.edit', $post) }}" 
                                   class="btn btn-light btn-round mb-0 {{ ! auth()->guard('admin')->user()->can('post.actions', $post)? 'disabled':'' }}"  
                                   data-bs-placement="top" 
                                   title="{{ __('dashboard/posts.post-list.edit') }}">
                                    <i class="bi bi-pencil-square"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
            <!-- Table body END -->
        </table>
        <div @class(['board-message', 'd-none' => $posts[0] != null])>
            <p class="h2">
                {{ __('dashboard/posts.post-list.no_posts') }}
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