$(document).ready(function () {
    let path = window.location.pathname.split('/');
    let messageId = path[5];        
    if (messageId) {
        $.ajax({
            url: $('meta[name="message_update_status"]').attr('content'),
            type: 'POST',
            data: {
                _token: $('meta[name="_token"]').attr('content'),
                messageId: messageId,
                status: 'read'
            },
            error: function(xhr) {
                console.log(xhr);
            }
        });
    }
   
    $(document).on('click', '.message-btn', function (e) {
        e.preventDefault();
        let targetUrl = $(this).attr('href');
        $('.message-btn').removeClass('disabled');
        let sidebarEl = document.getElementById('messagesSidebar');
        let sidebarInstance = bootstrap.Offcanvas.getInstance(sidebarEl);
        if (sidebarInstance) {
            sidebarInstance.hide();
        }
        $.ajax({
            url: targetUrl,
            type: 'GET',
            headers: { 'X-Inbox-Load': 'true' },
            beforeSend: function () {
                $('.message-container').addClass('loading');
            },
            success: function (response) {
                if (response) {
                    $('.message-container').html(response);
                    history.pushState({}, '', targetUrl);
                }
            },
            error: function (xhr) {
                console.log(xhr);
            },
            complete: function () {
                $('.message-container').removeClass('loading');
            }
        });

        let messageId = $(this).attr('x-message-id');
        let messageStatus = $(this).attr('x-message-status');
        if(messageStatus === 'new'){                
            let update_status_route = $('meta[name="message_update_status"]').attr('content');
            let _token = $('meta[name="_token"]').attr('content');
            $.ajax({
                url: update_status_route,
                type: 'POST',
                data: {
                    _token,
                    messageId,
                    status: 'read'
                },
                success: function (response) {
                    if(response.status) {
                        let messageItem = $(`.message-btn[x-message-id="${messageId}"]`);                        
                        messageItem.find('.badge.bg-success').addClass('d-none');
                        messageItem.attr('x-message-status', 'read');
                    }
                },
                error: function (xhr) {
                    console.log(xhr);
                },
            });
        }
    });

        let page = 1;
    let isLoading = false;
    let hasMorePages = true;

    // Load more    
    if ($('.messages-ul li').length > 1) {        
        const container = document.querySelector('#messages-container');
        const sentinel = document.querySelector('#load-more-sentinel');
        const inboxBaseUrl = window.location.origin + window.location.pathname;
        const observer = new IntersectionObserver((entries) => {
            if (entries[0].isIntersecting && !isLoading && hasMorePages) {
                isLoading = true;
                
                $.ajax({
                    url: inboxBaseUrl,
                    headers: { 'X-Inbox-Load': 'false' },
                    type: 'GET',
                    data: {
                        page: ++page,
                    },
                    success: function(response){   
                        isLoading = false;
                        $('.main-content').append(response.body);
                        if(!response.hasMorePage){
                            $('.list-loader').addClass('d-none');
                        };
                        
                    },
                    error: function(xhr){
                        console.log(xhr);
                    }
                })
                
            }
        }, { threshold: 1.0 });
        observer.observe(sentinel);
    }

    $(document).on('click', '.btn-modal',function(){
        let actionType = $(this).attr('data-x-submit');
        let _token = $('meta[name="_token"]').attr('content');
        let contact_inbox = $('meta[name="contact-inbox"]').attr('content');
        
        if(actionType == 'delete-and-ban'){
            let contact_messages_delete_ban = $('meta[name="contact-messages-delete-ban"]').attr('content');
            let messageId = $(this).attr('data-x-id');
            $.ajax({
                type:'DELETE',
                url:contact_messages_delete_ban,
                data:{
                    _token,
                    messageId
                },
                beforeSend: function () {
                    $('.message-container').addClass('loading');
                },
                complete: function () {
                    $('.message-container').removeClass('loading');
                },
                success: function(response){                    
                    if(response.status){
                        history.pushState({}, '', contact_inbox);
                        $('.message-empty-state').removeClass('d-none');
                        $('.message-details').addClass('d-none');
                        let messageItem = $(`.message-btn[x-message-id="${messageId}"]`);  
                        messageItem.closest('li').remove();
                        if($('.messages-ul li').length == 1){
                            $('.no-messages-list').removeClass('d-none');
                        }
                    }
                    if(response.status == false){
                        laravelNotify(response.type, response.title, response.message);
                    }
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });
        }
        if(actionType == 'delete-single'){
            let contact_messages_destroy = $('meta[name="contact-messages-destroy"]').attr('content');
            let messageId = $(this).attr('data-x-id');
            $.ajax({
                type:'DELETE',
                url:contact_messages_destroy,
                data:{
                    _token,
                    messageId
                },
                beforeSend: function () {
                    $('.message-container').addClass('loading');
                },
                complete: function () {
                    $('.message-container').removeClass('loading');
                },
                success: function(response){
                    if(response.status){
                        history.pushState({}, '', contact_inbox);
                        $('.message-empty-state').removeClass('d-none');
                        $('.message-details').addClass('d-none');
                        let messageItem = $(`.message-btn[x-message-id="${messageId}"]`);  
                        messageItem.closest('li').remove();
                        if($('.messages-ul li a[x-message-status="replied"]').length == 0){
                            $('.delete_all_container').addClass('d-none');
                        }
                        if($('.messages-ul li').length == 1){
                            $('.no-messages-list').removeClass('d-none');
                        }
                    }
                    if(response.status == false){
                        laravelNotify(response.type, response.title, response.message);
                    }
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });
        }
        if(actionType == 'delete-all'){
            let contact_messages_destroy_all = $('meta[name="contact-messages-destroy-all"]').attr('content');
            $.ajax({
                type:'DELETE',
                url:contact_messages_destroy_all,
                data:{
                    _token
                },
                beforeSend: function () {
                    $('.message-container').addClass('loading');
                },
                complete: function () {
                    $('.message-container').removeClass('loading');
                },
                success: function(response){
                    if(response.status){
                        history.pushState({}, '', contact_inbox);
                        $('.message-empty-state').removeClass('d-none');
                        $('.message-details').addClass('d-none');
                        $('.messages-ul li a[x-message-status="replied"]').closest('li').remove();
                        $('.delete_all_container').addClass('d-none');
                        if($('.messages-ul li').length == 1){
                            $('.no-messages-list').removeClass('d-none');
                        }  
                    }
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });
        }
        closeModal();
    });

    $(document).on('click','#replyBtn', function(e){
        e.preventDefault();
        let _token = $('meta[name="_token"]').attr('content');
        let contact_messages_reply = $('meta[name="contact-messages-reply"]').attr('content');
        let messageId = $(this).attr('data-x-id');

        $.ajax({
            type:'POST',
            url:contact_messages_reply,
            data:{
                _token,
                messageId
            },
            beforeSend: function () {
                $('.reply-content').addClass('d-none');
                $('.reply-loading').removeClass('d-none');
            },
            complete: function () {
                $('.reply-content').removeClass('d-none');
                $('.reply-loading').addClass('d-none');
            },
            success: function(response){
                if(response.status){
                    $('#confirmReplyBtn').removeClass('d-none')
                    $('#replyBtn').addClass('d-none')
                    window.open(response.targetUrl, '_blank');
                }
                if(response.status == false){
                    if(!response.is_impty){
                        $('.delete-container').removeClass('d-none')
                        $('.actions-container').addClass('d-none')
                    }
                    laravelNotify(response.type, response.title, response.message);
                }
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    })
    $(document).on('click','#confirmReplyBtn', function(e){
        let messageId = $(this).attr('data-x-id');
        let update_status_route = $('meta[name="message_update_status"]').attr('content');
        let _token = $('meta[name="_token"]').attr('content');
        $.ajax({
            type:'POST',
            url:update_status_route,
            data:{
                _token,
                messageId,
                status:'replied'
            },
            beforeSend: function () {
                $('.message-container').addClass('loading');
            },
            complete: function () {
                $('.message-container').removeClass('loading');
                $('.delete-container').removeClass('d-none');
                $('.actions-container').addClass('d-none');
            },
            success: function(response){
                if(response.status){
                let path = window.location.pathname.split('/');
                let messageItem = $(`.message-btn[x-message-id="${messageId}"]`); 
                let repliedText = path[1] == 'en' ? 'replied' : 'مُجاب عليها';                                           
                messageItem.find('.badge.bg-success').removeClass('d-none').addClass('bg-dark').removeClass('bg-success').text(repliedText);
                messageItem.attr('x-message-status', 'replied');
                $('.delete_all_container').removeClass('d-none');
                }
            },
            error: function(xhr){
                console.log(xhr);
            }
        });
    })
});