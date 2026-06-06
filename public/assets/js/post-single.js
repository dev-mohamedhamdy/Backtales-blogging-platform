$(document).ready(function () {
	// Check if there is any element marked with data-sticky
	// If found, initialize Sticky.js to make it fixed on scroll
	if (document.querySelector('[data-sticky]')) {
		new Sticky('[data-sticky]');
	}
    
	// Like
	$('#post_like').on('click', function(){
		let _token = $('meta[name="_token"]').attr('content');
		let post_id = $('#post_id').val();
		let like_post_route = $('meta[name="like_post_route"]').attr('content');
		let status = $(this).data('status');
		let btn = $(this);	
		status = !status;
		$(this).data('status', status);
		if(status){
			$(this).addClass('active-like')
		}else{
			$(this).removeClass('active-like')
		};	

		$.ajax({
			url: like_post_route,
			type: 'POST',
			data:{
				_token,
				post_id,
				status,
			},
			success: function (response){
				const countComments = $('.likes_count');
				const text = countComments.text().trim();
				const number = Number(text);
				if (!Number.isNaN(number) && Number.isInteger(number)) {
					if(response.type == 'error'){
						laravelNotify(response.type, response.title, response.message);
						btn.prop('disabled', true)
					}
					if(response.status){
						countComments.text(Math.max(number + 1, 0));
					};
					if(!response.status){
						countComments.text(Math.max(number - 1, 0));
					};
				}
			},
			error: function (xhr){
				console.log(xhr);
			}
		})
	})

	// Save
	$('#post_save').on('click', function(){
		let _token = $('meta[name="_token"]').attr('content');
		let post_id = $('#post_id').val();
		let save_post_route = $('meta[name="save_post_route"]').attr('content');
		let btn = $(this);
		let status = $(this).data('status');
		status = !status;
		$(this).data('status', status);
		if(status){
			$(this).addClass('active-save')
		}else{
			$(this).removeClass('active-save')
		};

		$.ajax({
			url: save_post_route,
			type: 'POST',
			data:{
				_token,
				post_id,
				status,
			},
			success: function(response){
				if(response.type == 'error'){
					laravelNotify(response.type, response.title, response.message);
					btn.prop('disabled', true)
				}
			},
			error: function (xhr){
				console.log(xhr);
			}
		})
	})

	// share
	$(document).on('click', '.share-buttons > .nav-item > a', function (e) {
		e.preventDefault();

		const url = $(this).attr('href');
		if (!url || url === '#') return;
		const width  = 800;
		const height = 500;
		const top  = (window.innerHeight - height) / 2 + window.screenY;
		const left = (window.innerWidth  - width)  / 2 + window.screenX;
		window.open(
			url,
			'shareWindow',
			`width=${width},height=${height},top=${top},left=${left},toolbar=0,location=0,menubar=0,scrollbars=1,resizable=1`
		);
		
		if($('#user_is_verified').val() == 1){
			let _token = $('meta[name="_token"]').attr('content');
			let post_id = $('#post_id').val();
			let share_post_route = $('meta[name="share_post_route"]').attr('content');
			let btn = $('.share-buttons > .nav-item > a');
	
			$.ajax({
				url: share_post_route,
				type: 'POST',
				data:{
					_token,
					post_id,
				},
				success: function(response){				
					if(response.type == 'error'){
						laravelNotify(response.type, response.title, response.message);
						btn.addClass('disabled')
					}
				},
				error: function (xhr){
					console.log(xhr);
				}
			});
		}
	});

	function commentActions(){
		let _token = $('meta[name="_token"]').attr('content');
		let comment_likes_route = $('meta[name="comment_likes_route"]').attr('content');
		let comment_dislikes_route = $('meta[name="comment_dislikes_route"]').attr('content');

		function actionRequest(url,comment_id,type){
			$.ajax({
				url,
				type:'POST',
				data:{
					_token,
					comment_id,
					type
				},
				error: function(xhr){
					console.log(xhr);
				}
			})
		}

		// Comment like
		$('.btn-comment-like').on('click', function () {
			let comment_id = $(this).attr('x-comment-id')
			
			// toggle like on itself
			const isActive = $(this).hasClass('active');
	
			// counts elements
			const $likeCountEl = $(this).find('.like-count');
			const $dislikeBtn = $(this).siblings('.btn-comment-dislike');
			const $dislikeCountEl = $dislikeBtn.find('.dislike-count');
	
			// read counts as pure integers only (digits only)
			const likeText = $likeCountEl.text().trim();
			const dislikeText = $dislikeCountEl.text().trim();
			const likeIsNumber = /^[0-9]+$/.test(likeText);
			const dislikeIsNumber = /^[0-9]+$/.test(dislikeText);
	
			if (isActive) {
				// deactivate like
				$(this).removeClass('active').attr('aria-pressed', false);
	
				// decrease like count when turning off (if pure number and > 0)
				if (likeIsNumber) {
					const likeVal = parseInt(likeText, 10);
					if (likeVal > 0) $likeCountEl.text(likeVal - 1);
				}
				actionRequest(comment_likes_route, comment_id, 'unLike')			
			} else {
				// activate like
				$(this).addClass('active').attr('aria-pressed', true);
	
				// increase like count when turning on (if pure number)
				if (likeIsNumber) {
					$likeCountEl.text(parseInt(likeText, 10) + 1);
				}
	
				// if dislike was active, turn it off and decrease its count
				if ($dislikeBtn.hasClass('active')) {
					if (dislikeIsNumber) {
						const dislikeVal = parseInt(dislikeText, 10);
						if (dislikeVal > 0) $dislikeCountEl.text(dislikeVal - 1);
					}
				}
	
				// deactivate dislike
				$(this).siblings('.btn-comment-dislike').removeClass('active').attr('aria-pressed', false);
				actionRequest(comment_likes_route, comment_id, 'like')
			}
		});
	
		// Comment Dislike
		$('.btn-comment-dislike').on('click', function () {
			let comment_id = $(this).attr('x-comment-id')

			// toggle dislike on itself
			const isActive = $(this).hasClass('active');
	
			// counts elements
			const $dislikeCountEl = $(this).find('.dislike-count');
			const $likeBtn = $(this).siblings('.btn-comment-like');
			const $likeCountEl = $likeBtn.find('.like-count');
	
			// read counts as pure integers only (digits only)
			const dislikeText = $dislikeCountEl.text().trim();
			const likeText = $likeCountEl.text().trim();
			const dislikeIsNumber = /^[0-9]+$/.test(dislikeText);
			const likeIsNumber = /^[0-9]+$/.test(likeText);
	
			if (isActive) {
				// deactivate dislike
				$(this).removeClass('active').attr('aria-pressed', false);
	
				// decrease dislike count when turning off (if pure number and > 0)
				if (dislikeIsNumber) {
					const dislikeVal = parseInt(dislikeText, 10);
					if (dislikeVal > 0) $dislikeCountEl.text(dislikeVal - 1);
				}
				actionRequest(comment_dislikes_route, comment_id, 'unDislike')
			} else {
				// activate dislike
				$(this).addClass('active').attr('aria-pressed', true);
	
				// increase dislike count when turning on (if pure number)
				if (dislikeIsNumber) {
					$dislikeCountEl.text(parseInt(dislikeText, 10) + 1);
				}
	
				// if like was active, turn it off and decrease its count
				if ($likeBtn.hasClass('active')) {
					if (likeIsNumber) {
						const likeVal = parseInt(likeText, 10);
						if (likeVal > 0) $likeCountEl.text(likeVal - 1);
					}
				}
	
				// deactivate like
				$(this).siblings('.btn-comment-like').removeClass('active').attr('aria-pressed', false);
				actionRequest(comment_dislikes_route, comment_id, 'dislike')
			}
		});
	}
	commentActions();

	// Send comment
	$('.send_comment').on('click', function(){
		let comment = $('.comment_text').val();
		let _token = $('meta[name="_token"]').attr('content');
		let post_id = $('#post_id').val();
		let send_comment_route = $('meta[name="send_comment_route"]').attr('content');
		let main_icon = $('.main-icon');
		let loader = $('.loader');
		let btn_title = $('.btn-title');
		let path = window.location.pathname.split('/');  
		let sendingText = path[1] == 'en' ? 'Sending ..' : 'جاري الإرسال';
		let sendText = path[1] == 'en' ? 'Send ..' : 'إرسال';
		// Loding status
		main_icon.addClass('d-none');
		loader.removeClass('d-none');
		$('.send_comment').prop('disabled', true);
		btn_title.text(sendingText);

		function removeLoader(){
			main_icon.removeClass('d-none');
			loader.addClass('d-none');
			$('.send_comment').prop('disabled', false);
			btn_title.text(sendText);
		}
		
		$.ajax({
			type: 'POST',
			url: send_comment_route,
			data:{
				_token,
				comment,
				post_id
			},
			success: function(response){
				if(response.status){
					$('.comment_error').addClass('d-none');
					$('.container-comments').html(response.body);
					$('.comment_text').val('');
					removeLoader();
					commentActions();
				}
				if(response.status == false){
					$('.comment_error').removeClass('d-none').text(response.errors.comment);
					removeLoader();
					commentActions();
				};
			},
			error: function(xhr){
				console.log(xhr);
			}
		});
	});

	// delete comment
	$(document).on('click', '.delete_comment', function (e) {
		e.preventDefault();

		const btn = $(this); 
		const _token = $('meta[name="_token"]').attr('content');
		const destroy_comment_route = $('meta[name="destroy_comment_route"]').attr('content');
		const comment_id = btn.attr('x-comment-id');
		const post_id = $('#post_id').val();

		btn.prop('disabled', true);

		$.ajax({
			url: destroy_comment_route,
			type: 'DELETE',
			data: {
				_token,
				comment_id,
				post_id
			},
			success: function (response) {
				if(response.status){
					if(!response.commentsExists){
						$('.comments').addClass('d-none');
						$('.empty-comments').removeClass('d-none');
					}
					btn.closest('.comment-card').addClass('d-none');
					const countComments = $('.comments_count');
					const text = countComments.text().trim();
					const number = Number(text);
					if (!Number.isNaN(number) && Number.isInteger(number)) {
						countComments.text(Math.max(number - 1, 0));
					}
				}
			},
			error: function (xhr) {
				console.log(xhr);
				btn.prop('disabled', false);
			}
		});
	});

	// comment report
	$(document).on('click', '.send_report', function (e) {
		e.preventDefault();

		const btn = $(this);
		const _token = $('meta[name="_token"]').attr('content');
		const report_comment_route = $('meta[name="report_comment_route"]').attr('content');
		const comment_id = btn.attr('x-comment-id');
		const report = btn.closest('.dropdown-menu').find('#report_reason').val();

		$.ajax({
			url: report_comment_route,
			type: 'POST',
			data: {
				_token,
				report,
				comment_id
			},
			success: function (response) {
				if(response.status){
					btn.closest('.dropdown-menu').find('.report-container').addClass('d-none')
					btn.closest('.dropdown-menu').find('.reported-ms').removeClass('d-none')
				};
			},
			error: function (xhr) {
				console.log(xhr);
			}
		});
	});


	// ########################### Post views ############################
	// -----------------------------
	// Cookie helper functions
	// -----------------------------

	// Retrieve a cookie value by name
	function getCookie(name) {
		const value = `; ${document.cookie}`;
		const parts = value.split(`; ${name}=`);
		if (parts.length === 2) return parts.pop().split(';').shift();
	}

	// Create or update a cookie with expiration in days
	function setCookie(name, value, days) {
		const date = new Date();
		date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
		document.cookie = `${name}=${value}; expires=${date.toUTCString()}; path=/`;
	}

	// -----------------------------
	// Read required meta data
	// -----------------------------

	// CSRF token for secure POST request
	let _token = $('meta[name="_token"]').attr('content');

	// Tracking endpoint URL
	let track_post_view = $('meta[name="track_post_view"]').attr('content');

	// Unique identifier for the current page
	let post_id = $('#post_id').val();

	// -----------------------------

	// -----------------------------
	// Prevent duplicate tracking within 24 hours
	// -----------------------------

	// Create a page-specific cookie name (safe encoding)
	let pageCookieName = 'viewed_' + btoa(post_id).replace(/=/g, '');

	// Check if this page was already counted within 24 hours
	let alreadyViewed = getCookie(pageCookieName);

	// Persistent viewer identifier (stored for 1 year)
    let viewer_id = getCookie('viewer_id');
    
    if (!viewer_id) {
        viewer_id = crypto.randomUUID(); // Generate new UUID
        setCookie('viewer_id', viewer_id, 365); // Store for 1 year
    }

	// Only send request if not already tracked
	if (!alreadyViewed) {
		$.ajax({
			url: track_post_view,
			type: 'POST',
			data: {
				_token,
				post_id,
				viewer_id,
			},

			success: function (r) {
				// Mark this page as viewed for 24 hours
				setCookie(pageCookieName, 1, 1);
			},

			error: function (xhr) {
				console.log(xhr);
			}
		});
	}

	if (window.location.hash) {
		setTimeout(() => {
			const el = document.querySelector(window.location.hash);
			if (el) {
				el.scrollIntoView({ 
					behavior: 'smooth', 
					block: 'center',
				});
			}
		}, 1000);
	}
});

