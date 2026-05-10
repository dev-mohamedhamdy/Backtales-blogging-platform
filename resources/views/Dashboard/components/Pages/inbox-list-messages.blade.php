@foreach ($messages as $message)
    <li class="p-3 border-bottom bg-body-tertiary message-item">
        <a href="{{ route('contact.inbox', $message) }}"
            class="d-flex btn justify-content-between align-items-center send-data message-btn"
            x-message-id={{ $message->id }}
            x-message-status={{ $message->status }}>

            <div class="d-flex align-items-center">
                <img src={{ asset('assets/images/avatar/default/default-avatar.png') }} class="rounded-circle me-3 shadow-sm" width="40" height="40">

                <div>
                    <p class="fw-bold mb-0">{{ $message->name }}</p>
                    <p
                        class="small mb-0 {{ $message->status == 'replied' ? 'text-muted' : '' }}">
                        {{ $message->subject }}
                    </p>
                </div>
            </div>

            <div class="text-end">
                <p
                    class="small mb-1 {{ $message->status == 'replied' ? 'text-muted' : '' }}">
                    {{ $message->created_at->diffForHumans() }}
                </p>

                <span
                    class="badge bg-success {{ $message->status != 'new' ? 'd-none' : '' }}">
                    {{ __('dashboard/main.contact-inbox.status_new') }}
                </span>

                <span
                    class="badge bg-dark {{ $message->status != 'replied' ? 'd-none' : '' }}">
                    {{ __('dashboard/main.contact-inbox.status_replied') }}
                </span>
            </div>
        </a>
    </li>
@endforeach