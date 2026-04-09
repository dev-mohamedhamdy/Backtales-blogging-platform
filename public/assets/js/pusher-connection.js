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
        contact_channel.bind('contact.message.created', function() {  
            let path = window.location.pathname.split('/');          
            
            // Refresh the notifications dropdown/body from the server
            $(".notifications-body").load("/"+path[1]+"/dashboard/post/add .notifications-body > *");
            
            // Ensure the notification indicator is visible
            $('.notif-impty').removeClass('d-none');
            
            // If the user is currently viewing the messages list page, refresh the list dynamically
            let messagesList = $('.messages-list');    
            if(messagesList.length !== 0){
                let contact_inbox = $('meta[name="contact-inbox"]').attr('content');
                messagesList.load(contact_inbox+" .messages-list > *");
            }
        });


        // --- Reports Subscription ---

        // Subscribe to the private channel for system and comment reports
        var report_channel = pusher.subscribe('private-report-channel');

        // Listen for report-related events (Add/Delete)
        report_channel.bind('report.channel', function(data) { 
            let current_user_id = $('meta[name="user_id"]').attr('content');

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
                    $('.reports-count-nav, .notif-badge').removeClass('d-none');
                    $('.no-reports-board').addClass('d-none');
                    $('.reports-count-container')
                        .removeClass('bg-success-subtle text-success')
                        .addClass('bg-danger-subtle text-danger');
                } else {
                    $('.reports-count-nav, .notif-badge').addClass('d-none');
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