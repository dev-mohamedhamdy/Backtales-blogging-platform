<div class="comments {{ count($comments) == 0 ? 'd-none' : '' }}">
    <h3><span class="comments_count">{{ number_short(count($comments)) }}</span> {{ __('web/pages.post.comments') }}</h3>
    @foreach ($comments as $comment)
        <!-- Comment level 1-->
        <div class="my-2 p-3 d-flex comment-card" id="comment-{{ $comment->id }}">
            <img class="avatar avatar-md rounded-circle float-start me-3" referrerpolicy="no-referrer"
                src="{{ avatar_url($comment->user, 'web') }}" alt="avatar" />
            <div class="w-100">
                <div class="mb-2 position-relative btn_report">
                    <h5 class="m-0"><a
                            href="{{ route('user.web.details', $comment->user) }}">{{ $comment->user->f_name . ' ' . $comment->user->l_name }}</a>
                    </h5>
                    <span class="me-3 small">
                        @php
                            $date = \Carbon\Carbon::parse($comment->created_at);
                            if (request()->is('en/*')) {
                                echo $date->format('M j, Y \a\t g:i a');
                            } else {
                                echo $date->locale(app()->getLocale())->translatedFormat('j M Y في g:i a');
                            }
                        @endphp
                    </span>
                    <!-- report and delete comment -->
                    <div class="nav-item dropdown ms-5 container_settings">
                        <!-- Toggle button -->
                        <button id="bd-theme-{{ $comment->id }}" type="button" class="btn p-0"
                            data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-three-dots-vertical fs-5 text-dark"></i>
                        </button>

                        <!-- Dropdown menu -->
                        <ul class="dropdown-menu dropdown-menu-end p-2" data-bs-auto-close="outside"
                            aria-labelledby="bd-theme-{{ $comment->id }}">

                            @if ($comment->user_id == auth()->id())
                                <li>
                                    <button type="button" class="btn d-block m-auto w-100 delete_comment"
                                        x-comment-id="{{ $comment->id }}">
                                        <i class="bi bi-trash3"></i> {{ __('web/pages.post.delete') }}
                                    </button>
                                </li>
                            @else
                                <div class="reported-ms {{ $userReports[$comment->id] ?? null ? '' : 'd-none' }}">
                                    <li class="d-flex ">
                                        <p class="p-1 d-block m-auto"><i class="bi bi-check2-circle mt-2"></i> {{ __('web/pages.post.report_received') }}</p>
                                    </li>
                                </div>
                                <div class="report-container {{ $userReports[$comment->id] ?? null ? 'd-none' : '' }}">
                                    <li class="mb-2 fw-bold">{{ __('web/pages.post.report') }}</li>
                                    <li>
                                        <select class="form-select mb-3" id="report_reason">
                                            <option selected disabled>{{ __('web/pages.post.placeholder') }}</option>
                                            <option value="offensive">{{ __('web/pages.post.offensive') }}</option>
                                            <option value="hate_speech">{{ __('web/pages.post.hate_speech') }}</option>
                                            <option value="spam">{{ __('web/pages.post.spam') }}</option>
                                            <option value="misinformation">{{ __('web/pages.post.misinformation') }}</option>
                                            <option value="threats">{{ __('web/pages.post.threats') }}</option>
                                            <option value="sexual_content">{{ __('web/pages.post.sexual') }}</option>
                                            <option value="impersonation">{{ __('web/pages.post.impersonation') }}</option>
                                            <option value="privacy">{{ __('web/pages.post.privacy') }}</option>
                                            <option value="copyright">{{ __('web/pages.post.copyright') }}</option>
                                            <option value="other">{{ __('web/pages.post.other') }}</option>
                                        </select>
                                    </li>
                                    <li>
                                        <div>
                                            @auth
                                                {{-- Display the button for logged-in users to submit a report --}}
                                                <button type="button" class="btn btn-danger w-100 send_report"
                                                    x-comment-id="{{ $comment->id }}">
                                                    {{ __('web/pages.post.send_report') }}
                                                </button>
                                            @else
                                                {{-- Redirect guests to the sign-in page if they try to report --}}
                                                <a href="{{ route('user.signin') }}" class="btn btn-danger w-100">
                                                    {{ __('web/pages.post.send_report') }}
                                                </a>
                                            @endauth
                                        </div>
                                    </li>
                                </div>
                            @endif
                        </ul>
                    </div>
                </div>
                <p>
                    {!! nl2br(e($comment->content)) !!}
                </p>
                <div class="d-flex align-items-center justify-content-end gap-3 mt-2">
                    @auth
                        <!-- Like -->
                        <button type="button"
                            class="btn btn-sm btn-outline-success d-flex align-items-center gap-1 btn-comment-like
                    {{ array_key_exists($comment->id, $userCommentsAction) && $userCommentsAction[$comment->id] == 'like' ? 'active' : '' }}"
                            data-action="like" aria-pressed="true" x-comment-id="{{ $comment->id }}">
                            <i class="bi bi-hand-thumbs-up"></i>
                            <span class="like-count">{{ number_short($comment->likes_count ?? 0) }}</span>
                        </button>
                        <!-- Dislike -->
                        <button type="button"
                            class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1 btn-comment-dislike
                    {{ array_key_exists($comment->id, $userCommentsAction) && $userCommentsAction[$comment->id] == 'dislike' ? 'active' : '' }}"
                            data-action="dislike" aria-pressed="false" x-comment-id="{{ $comment->id }}">
                            <i class="bi bi-hand-thumbs-down"></i>
                            <span class="dislike-count">{{ number_short($comment->dislikes_count ?? 0) }}</span>
                        </button>
                    @else
                        <!-- Like -->
                        <a href="{{ route('user.signin') }}"
                            class="btn btn-sm btn-outline-success d-flex align-items-center gap-1">
                            <i class="bi bi-hand-thumbs-up"></i>
                            <span class="like-count">{{ number_short($comment->likes_count ?? 0) }}</span>
                        </a>
                        <!-- Dislike -->
                        <a href="{{ route('user.signin') }}"
                            class="btn btn-sm btn-outline-danger d-flex align-items-center gap-1">
                            <i class="bi bi-hand-thumbs-down"></i>
                            <span class="dislike-count">{{ number_short($comment->dislikes_count ?? 0) }}</span>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    @endforeach
</div>
<div class="w-100 text-center py-5 empty-comments {{ count($comments) != 0 ? 'd-none' : '' }}">
    <div class="mb-3">
        <i class="bi bi-chat-dots fs-1 text-muted"></i>
    </div>

    <h5 class="mb-2 fw-semibold">
        {{ __('web/pages.post.be_first_comment') }}
    </h5>

    <p class="text-muted mb-3">
        {{ __('web/pages.post.no_comments_yet') }}
    </p>

    <div class="d-flex justify-content-center gap-3 text-muted fs-4">
        <i class="bi bi-hand-thumbs-up"></i>
        <i class="bi bi-chat"></i>
        <i class="bi bi-emoji-smile"></i>
    </div>
</div>