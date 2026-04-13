$(document).ready(function(){
    $('.subscription-form').submit(function(e){
        e.preventDefault();

        const form = $(this);
        const emailInput = form.find('input[name="email"]');
        const subscribeBtn = form.find('button[type="submit"]');

        const subscription_store = $('meta[name="subscription-store"]').attr('content');
        const _token = $('meta[name="_token"]').attr('content');

        $.ajax({
            url: subscription_store,
            type: 'POST',
            headers: {
                'data-response': true
            },
            data: {
                _token,
                email: emailInput.val(),
                type: 'guest'
            },
            beforeSend: function () {
                subscribeBtn.find('.subscribe-content-btn').addClass('d-none');
                subscribeBtn.find('.subscribe-loading-btn').removeClass('d-none');
                subscribeBtn.prop('disabled', true);
                emailInput.prop('disabled', true);
            },
            complete: function () {
                subscribeBtn.find('.subscribe-content-btn').removeClass('d-none');
                subscribeBtn.find('.subscribe-loading-btn').addClass('d-none');
                subscribeBtn.prop('disabled', false);
                emailInput.prop('disabled', false);
            },
            success: function(respons){                
                if(respons.status){
                    $('#email_subscription_error').addClass('d-none');  
                    $('.subscription-overlay').removeClass('d-none');                
                    emailInput.val('');
                }
                if(respons.status == false){
                    $('#email_subscription_error').removeClass('d-none').text(respons.errors.email[0])                    
                }
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });

    })
    $('.hide-subscription-ms').on('click', function () {
        $('.subscription-overlay').fadeOut(400, function(){
            $('.subscription-overlay').addClass('d-none');
        });
    });
});