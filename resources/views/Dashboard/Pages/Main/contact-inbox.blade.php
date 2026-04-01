@extends('Dashboard.layout')

@section('main')
<main class="messages-page">
	<section class="pt-4">
		<div class="container">
			<div class="row">
				<!-- Sidebar -->
				<div class="col-md-5 col-lg-4 col-xl-4">
					<div class="offcanvas offcanvas-start" tabindex="-1" id="messagesSidebar">
						
						<div class="offcanvas-header border-bottom">
							<h5 class="offcanvas-title">Incoming Messages</h5>
							<button type="button" class="btn-close" data-bs-dismiss="offcanvas"></button>
						</div>
						<div class="offcanvas-body p-0">
							<div class="card shadow-sm messages-sidebar-card h-100">
								
								<div class="card-header bg-white border-bottom py-3 d-none d-md-block">
									<h5 class="mb-0">Incoming Messages</h5>
								</div>

								<div class="card-body p-0 messages-sidebar-body d-flex flex-column messages-list">

									<ul class="list-unstyled mb-0 flex-grow-1 overflow-auto">
										@forelse ($messages as $message)											
											<li class="p-3 border-bottom bg-body-tertiary">
												<a href="{{ route('contact.inbox',$message) }}" 
												class="d-flex btn justify-content-between align-items-center send-data message-btn"
												x-message-id={{ $message->id }}
												x-message-status={{ $message->status }}>

													<div class="d-flex align-items-center">
														<img src="{{ asset('assets/images/avatar/default/default-avatar.png') }}"
															class="rounded-circle me-3 shadow-sm"
															width="40" height="40">

														<div>
															<p class="fw-bold mb-0">{{ $message->name }}</p>
															<p class="small mb-0 {{ $message->status == 'replied'? 'text-muted' : '' }}">
																{{ $message->subject }}
															</p>
														</div>
													</div>

													<div class="text-end">
														<p class="small mb-1 {{ $message->status == 'replied'? 'text-muted' : '' }}">
															{{ $message->created_at->diffForHumans() }}
														</p>

														<span class="badge bg-success {{ $message->status != 'new'? 'd-none' : '' }}">
															new
														</span>

														<span class="badge bg-dark {{ $message->status != 'replied'? 'd-none' : '' }}">
															replied
														</span>
													</div>
												</a>
											</li>
										@empty
											<!-- Empty State -->
											<li class="text-center ">
												<div class="d-flex flex-column align-items-center justify-content-center text-muted default-list-message">
													
													<i class="bi bi-inbox fs-1 mb-3"></i>
													
													<h6 class="fw-bold">No messages yet</h6>
													
													<p class="small mb-0">
														You don't have any incoming messages right now.
													</p>

												</div>
											</li>
										@endforelse
									</ul>
									<div class="p-3 border-top {{ !$has_message_replied ? 'd-none':'' }}">
										<button data-bs-toggle="modal" data-bs-target="#generalModal" 
											data-x-submit="delete-all" 
											data-message-modal="Are you sure you deleted all the messages you replied to?"
											data-header-modal="Delete all messages"
											data-btn-class-modal="btn-danger"
											data-btn-class-rem-modal="btn-success"
											data-btn-content-modal="Delete"
											data-accept="false"
											data-bs-placement="top" 
											class="btn btn-outline-danger w-100" id="ignore-message-btn">
											<i class="bi bi-trash me-2"></i>
											Delete replied messages
										</button>
									</div>

								</div>
							</div>
						</div>

					</div>
				</div>

				<!-- Message Content -->
				<div class="col-12 col-md-7 col-lg-8 col-xl-8 message-container">
					@include('Dashboard.components.Pages.contact-inbox-message')
				</div>

			</div>
		</div>
	</section>
	@include('Dashboard.components.bootstrap-modal')
	@include('notify::components.notify')
</main>
<meta name="contact-messages-destroy" content="{{ route('contact.messages.destroy') }}">
<meta name="contact-messages-destroy-all" content="{{ route('contact.messages.destroy.all') }}">
<meta name="contact-messages-delete-ban" content="{{ route('contact.messages.delete-ban') }}">
<meta name="contact-messages-reply" content="{{ route('contact.message.reply') }}">
<meta name="contact-inbox" content="{{ route('contact.inbox') }}">
@endsection


@section('scripts')

@section('first-scripts')
<script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
<script src="{{ asset('assets/js/bootstrap-modal.js') }}"></script>
<script src="{{ asset('assets/js/laravel-notify-ajax.js') }}"></script>
<script src="{{ asset('assets/js/contact-inbox.js') }}"></script>
@endsection	