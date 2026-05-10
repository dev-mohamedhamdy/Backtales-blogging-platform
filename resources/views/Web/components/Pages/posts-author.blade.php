<div class="row gy-4">
    @php
        $categoriesLevels = categories_levels();
    @endphp
    @foreach ($posts as $post)
        <!-- Card item START -->
        <div class="col-sm-6 col-lg-4 mt-4 mb-4">
            <div class="card">
                <!-- Card img -->
                <div class="position-relative">
                    <img class="card-img" src="{{ asset('storage/dashboard/assets/images/posts/' . $post->image) }}"
                        alt="Card image">
                    <div class="card-img-overlay d-flex align-items-start flex-column p-3">
                        <!-- Card overlay bottom -->
                        <div class="w-100 mt-auto">
                            <!-- Card category -->
                            <a href="{{ route('categories.page', $post->category) }}" @class([
                                'badge mb-2',
                                'text-bg-info' => $categoriesLevels[$post->category->name] == 1,
                                'bg-primary' => $categoriesLevels[$post->category->name] == 2,
                                'text-bg-success' => $categoriesLevels[$post->category->name] == 3,
                                'text-bg-warning' => $categoriesLevels[$post->category->name] == 4,
                                'text-bg-danger' => $categoriesLevels[$post->category->name] == 5,
                            ])><i
                                    class="fas fa-circle me-2 small fw-bold"></i>{{ $post->category->name }}</a>
                        </div>
                    </div>
                </div>
                <div class="card-body px-0 pt-3">
                    <h4 class="card-title"><a href="{{ route('post.single', $post) }}"
                            class="btn-link text-reset fw-bold">{{ $post->title }}</a></h4>
                    <p class="card-text">{{ $post->description }}</p>
                    <!-- Card info -->
                    <ul class="nav nav-divider align-items-center d-none d-sm-inline-block">
                        <li class="nav-item">
                            <div class="nav-link">
                                <div class="d-flex align-items-center position-relative">
                                    <div class="avatar avatar-xs">
                                        <img referrerpolicy="no-referrer"
                                            src="{{ avatar_url($admin, 'dashboard') }}"
                                            class="rounded-circle avatar-img" alt="avatar">
                                    </div>
                                    <span class="ms-3">{{ __('web/pages.author.by') }} <p class="d-inline">
                                            {{ $admin->f_name . ' ' . $admin->l_name }}</p></span>
                                </div>
                            </div>
                        </li>
                        <li class="nav-item">
                            {{ request()->is('en/dashboard/*')
                                ? \Carbon\Carbon::parse($post->created_at)->format('d M Y')
                                : \Carbon\Carbon::parse($post->created_at)->translatedFormat('d M Y') }}
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        <!-- Card item END -->
    @endforeach
</div>
