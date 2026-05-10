<div class="mobile-users-toggle d-md-none mb-2">
    <button class="btn btn-primary" type="button" data-bs-toggle="offcanvas" data-bs-target="#messagesSidebar" aria-controls="messagesSidebar">
        <i class="bi bi-list-ul me-2"></i>{{ __('dashboard/main.contact-inbox.messages') }}
    </button>
</div>
@if (request()->route('currentMessage') != null)
<div class="chat-wrapper d-flex flex-column gap-3 h-100 message-details">
    <div class="card shadow-sm message-card">
        <div class="card-header border-bottom p-3 d-flex justify-content-between align-items-center flex-wrap gap-3">
            <div class="d-flex align-items-center">
                <img id="message-avatar" src="{{ asset('assets/images/avatar/default/default-avatar.png') }}" alt="avatar" class="rounded-circle me-3 shadow-sm" width="58" height="58">
                <div>
                    <h5 class="mb-0" id="message-name">{{ $currentMessage->name }}</h5>
                    <div class="message-meta" id="message-email">{{ $currentMessage->email }}</div>
                </div>
            </div>

            <div class="message-meta">
                <i class="far fa-clock me-1"></i>
                <span id="message-time">{{ $currentMessage->created_at->diffForHumans() }}</span>
            </div>
        </div>

        <div class="card-body p-4 ms-body">
            <p class="message-subject mb-2" id="message-subject">{{ $currentMessage->subject }}</p>
            <p class="message-text mb-0" id="message-text">{{ $currentMessage->message }}</p>
        </div>
    </div>

    <div class="card shadow-sm action-box">
        <div class="card-body p-4">
            <div class="mb-3">
                <h6 class="mb-1">{{ __('dashboard/main.contact-inbox.message_actions') }}</h6>
                <p class="text-muted mb-0">{{ __('dashboard/main.contact-inbox.message_actions_desc') }}</p>
            </div>

            <div class="d-flex flex-wrap gap-2 reply-actions">
                    <div class="{{ $currentMessage->status == 'replied' ?'d-none':''}} actions-container">
                        <button
                            id="confirmReplyBtn"
                            type="button"
                            data-x-id="{{ $currentMessage->id }}"
                            class="btn btn-success d-none">
                            <i class="bi bi-check2-all"></i>
                            {{ __('dashboard/main.contact-inbox.confirm_reply') }}
                        </button>
                        <button
                            type="button"
                            id="replyBtn"
                            data-x-id="{{ $currentMessage->id }}"
                            class="btn btn-primary">
                            <span class="reply-loading d-flex justify-content-center align-items-center gap-3 d-none">
                                <div class="loader"></div>
                                {{ __('dashboard/main.contact-inbox.replying') }}
                            </span>
                            <span class="reply-content d-flex justify-content-center align-items-center gap-1">
                                <i class="bi bi-envelope me-2"></i>
                                {{ __('dashboard/main.contact-inbox.reply_by_email') }}
                            </span>
                        </button>
    
                        <button data-bs-toggle="modal" data-bs-target="#generalModal" 
                            data-x-id="{{ $currentMessage->id }}"
                            data-x-submit="delete-and-ban" 
                            data-message-modal="{{ __('dashboard/main.contact-inbox.modal_delete_ban_msg') }}"
                            data-header-modal="{{ __('dashboard/main.contact-inbox.modal_delete_header') }}"
                            data-btn-class-modal="btn-danger"
                            data-btn-class-rem-modal="btn-success"
                            data-btn-content-modal="{{ __('dashboard/main.contact-inbox.modal_delete_btn') }}"
                            data-accept="true"
                            data-x-name="{{ $currentMessage->name }}" 
                            data-bs-placement="top" 
                            class="btn btn-outline-secondary" id="ignore-message-btn">
                            <i class="bi bi-x-circle me-2"></i>
                            {{ __('dashboard/main.contact-inbox.delete_and_ban') }}
                        </button>
                    </div>
                    <div class="{{ $currentMessage->status != 'replied' ?'d-none':''}} delete-container">
                        <!-- تم تصحيح رسالة التأكيد هنا لتكون للحذف فقط بدلاً من الحذف والحظر -->
                        <button data-bs-toggle="modal" data-bs-target="#generalModal" 
                            data-x-id="{{ $currentMessage->id }}"
                            data-x-submit="delete-single" 
                            data-message-modal="{{ __('dashboard/main.contact-inbox.modal_delete_msg') }}"
                            data-header-modal="{{ __('dashboard/main.contact-inbox.modal_delete_header') }}"
                            data-btn-class-modal="btn-danger"
                            data-btn-class-rem-modal="btn-success"
                            data-btn-content-modal="{{ __('dashboard/main.contact-inbox.modal_delete_btn') }}"
                            data-accept="true"
                            data-x-name="{{ $currentMessage->name }}" 
                            data-bs-placement="top" 
                            class="btn btn-outline-secondary" id="ignore-message-btn">
                            <i class="bi bi-x-circle me-2"></i>
                            {{ __('dashboard/main.contact-inbox.delete') }}
                        </button>
                    </div>
            </div>
        </div>
    </div>

</div>
@endif

<div class="card shadow-sm message-empty-state d-flex align-items-center justify-content-center {{ request()->route('currentMessage') != null ? 'd-none':'' }}">
    <div class="text-center p-5">

        <div class="mb-3">
            <i class="bi bi-chat-square-text fs-1 text-primary opacity-50"></i>
        </div>

        <h5 class="mb-2">{{ __('dashboard/main.contact-inbox.select_message') }}</h5>

        <p class="text-muted mb-0">
            {{ __('dashboard/main.contact-inbox.select_message_desc') }}
        </p>

    </div>
</div>
<div class="message-loading">
    <div class="loading-center">
        <div class="spinner-border text-primary" role="status"></div>
        <div class="loading-text mt-3">{{ __('dashboard/main.contact-inbox.loading_message') }}</div>
    </div>
</div>