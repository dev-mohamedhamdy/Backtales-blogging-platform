// Enable pusher logging - don't include this in production
Pusher.logToConsole = false;

var pusher = new Pusher('0c131073857e5cc704af', {
    cluster: 'mt1',
    authEndpoint: '/broadcasting/auth',
    auth: {
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="_token"]').getAttribute('content')
        }
    }
});

document.addEventListener('DOMContentLoaded', function () {
    
    // Check if the current user has the 'trusted-admin' privilege before initializing real-time listeners
    if(document.body.classList.contains('trusted-admin')){

        // --- Contact Messages Subscription ---

        // Subscribe to the private channel for contact form messages
        var contact_channel = pusher.subscribe('private-contact-messages');

        // Handle incoming new contact messages
        contact_channel.bind('contact.message.created', function(data) {  
            let path = window.location.pathname.split('/');          
            
            // Refresh the notifications dropdown/body from the server
            $(".notifications-body").load("/"+path[1]+"/dashboard/post/add .notifications-body > *");
                        
            // If the user is currently viewing the messages list page, refresh the list dynamically
            let messagesList = $('.messages-list');    
            if(messagesList.length !== 0){
                if(data.status == 'create-message'){
                    $('.no-messages-list').addClass('d-none');
                    if(Number($("input[name='messages_count']").val()) < 50){                        
                        let message = data.message;
                        let contact_inbox = $('meta[name="contact_inbox"]').attr('content');
                        let messageHtml = `
                            <li class="p-3 border-bottom bg-body-tertiary message-item">
                                <a href="${contact_inbox+'/'+message.id}" 
                                class="d-flex btn justify-content-between align-items-center send-data message-btn"
                                x-message-id="${message.id}" 
                                x-message-status="${message.status}">
    
                                    <div class="d-flex align-items-center">
                                        <img src="/assets/images/avatar/default/default-avatar.png" class="rounded-circle me-3 shadow-sm" width="40" height="40">
                                        
                                        <div>
                                            <p class="fw-bold mb-0">${message.name}</p>
                                            <p class="small mb-0 ${message.status === 'replied' ? 'text-muted' : ''}">
                                                ${message.subject}
                                            </p>
                                        </div>
                                    </div>
    
                                    <div class="text-end">
                                        <p class="small mb-1 ${message.status === 'replied' ? 'text-muted' : ''}">
                                            ${path[1] == 'en' ? '1 second ago' : 'منذ ثانية واحدة'}
                                        </p>
    
                                        <span class="badge bg-success ${message.status !== 'new' ? 'd-none' : ''}">
                                            ${path[1] == 'en' ? 'new' : 'جديدة'}
                                        </span>
    
                                        <span class="badge bg-dark ${message.status !== 'replied' ? 'd-none' : ''}">
                                            ${path[1] == 'en' ? 'replied' : 'مُجاب عليها'}
                                        </span>
                                    </div>
                                </a>
                            </li>`;
                        let lastMessage = $('.messages-ul .message-item:last');
                        if (lastMessage.length > 0) {
                            lastMessage.after(messageHtml);
                        } else {
                            $('.messages-ul').append(messageHtml);
                        }
                    }else{                        
                        $('.list-loader').removeClass('d-none')
                    }
                }
                let messageItem = $(`.message-btn[x-message-id="${data.id}"]`);  
                if(data.status == 'read'){
                    let contact_inbox = $('meta[name="contact-inbox"]').attr('content');
                    messageItem.find('.badge.bg-success').addClass('d-none');
                    messageItem.attr('x-message-status', 'read');
                }           
                if(data.status == 'replied'){
                    let repliedText = path[1] == 'en' ? 'replied' : 'مُجاب عليها';
                    messageItem.find('.badge.bg-success').removeClass('d-none').addClass('bg-dark').removeClass('bg-success').text(repliedText);
                    messageItem.attr('x-message-status', 'replied');
                    $('.delete_all_container').removeClass('d-none');
                }           
                if(data.status == 'delete-all'){
                    $('.messages-ul li a[x-message-status="replied"]').closest('li').remove();
                    $('.delete_all_container').addClass('d-none');
                    if($('.messages-ul li').length == 1){
                        $('.no-messages-list').removeClass('d-none');
                    }  
                }           
                if(data.status == 'signle-delete' || data.status == 'delete-and-ban'){
                    messageItem.closest('li').remove();
                    if($('.messages-ul li a[x-message-status="replied"]').length == 0){
                        $('.delete_all_container').addClass('d-none');
                    }
                    if($('.messages-ul li').length == 1){
                        $('.no-messages-list').removeClass('d-none');
                    }                                        
                }           
            }
        });


        // --- Reports Subscription ---

        // Subscribe to the private channel for system and comment reports
        var report_channel = pusher.subscribe('private-report-channel');

        // Listen for report-related events (Add/Delete)
        report_channel.bind('report.channel', function(data) { 
            let current_user_id = $('meta[name="user_id"]').attr('content');
            let path = window.location.pathname.split('/');          
            
            // Refresh the notifications dropdown/body from the server
            $(".notifications-body").load("/"+path[1]+"/dashboard/post/add .notifications-body > *");
            
            /**
             * Only update UI if:
             * 1. The action was performed by a different user (to avoid duplicate UI updates).
             * 2. OR it is a new report 'add' action.
             */
            if (current_user_id != data.user_id || data.type == 'add') {
                
                // Calculate the new report count based on the event type
                let latestCount = parseInt($('.reports-count-nav').first().text().trim()) || 0;
                let newCount = (data.type == 'add') ? latestCount + 1 : Math.max(0, latestCount - 1);
                
                // Sync counters across the dashboard and navigation bar
                $('.reports-count, .reports-count-nav').text(newCount);

                // Update UI visibility and styling based on whether there are active reports
                if (newCount > 0) {
                    $('.no-reports-board').addClass('d-none');
                    $('.reports-count-container')
                        .removeClass('bg-success-subtle text-success')
                        .addClass('bg-danger-subtle text-danger');
                } else {
                    $('.no-reports-board').removeClass('d-none');
                    $('.reports-count-container')
                        .addClass('bg-success-subtle text-success')
                        .removeClass('bg-danger-subtle text-danger');
                }

                // Handle the 'Add' action: Reload the reports container to fetch new data
                if (data.type == 'add') {
                    $(".reports").load(window.location.href + " .reports > *");
                } 
                // Handle the 'Delete' action: Fade out and remove the specific report item from the DOM
                else if (data.type == 'delete') {
                    let targetBtn = $(`button[data-x-id="${data.id}"]`); 
                    if (targetBtn.length > 0) {
                        targetBtn.closest('.report-item').fadeOut(400, function() {
                            $(this).remove(); // Permanently remove element after animation completes
                        });
                    }
                }
            }
        });
    }    
});