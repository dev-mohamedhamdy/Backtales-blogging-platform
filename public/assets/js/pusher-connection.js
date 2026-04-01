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
    
    if(document.body.classList.contains('trusted-admin')){
        var channel = pusher.subscribe('private-contact-messages');
        channel.bind('contact.message.created', function() {  
            let path = window.location.pathname.split('/');          
            $(".notifications-body").load("/"+path[1]+"/dashboard/post/add .notifications-body > *");
            $('.notif-impty').removeClass('d-none');
            let messagesList = $('.messages-list');    
            if(messagesList.length !== 0){
                let contact_inbox = $('meta[name="contact-inbox"]').attr('content');
                messagesList.load(contact_inbox+" .messages-list > *");
            }
        });
    }    
});