$('#contact-form').submit(function(e){
    e.preventDefault();
    $.ajaxSetup({
        processData: false,
        contentType: false,
        cache: false,
        headers: {
            'X-CSRF-TOKEN': $('meta[name="_token"]').attr('content')
        }
    });

    let submit_message_url = $('meta[name="contact_submit_message"]').attr('content');    
    let formData = new FormData(this);
    let path = window.location.pathname.split('/');  
    
    $('.submit-message').prop('disabled', true);
    $('.loader').removeClass('d-none');
    let sendingText = path[1] == 'en' ? 'Sending ...' : 'جاري الارسال ...';
    $('.submit-text').text(sendingText);
    
    function stopLoder(){
        $('.submit-message').prop('disabled', false);
        $('.loader').addClass('d-none');
        let sendMessageText = path[1] == 'en' ? 'Send Message' : 'إرسال الرسالة';                    
        $('.submit-text').text(sendMessageText);
    }
    $.ajax({
        url: submit_message_url,
        type: 'POST',
        data: formData,
        success: function(response){
            $('.error-ms').addClass('d-none');
            if (response && response.status === false && response.errors) {
                $.each(response.errors, function (key, value) {
                    $("#" + key + "_error").removeClass('d-none').html(value[0]);
                });
                stopLoder();
            }
            if(response && response.status){
                laravelNotify(response.type, response.title, response.message);
                $('.contact-input').val('');
                stopLoder();
            }
            
        },
        error: function(xhr){
            console.log(xhr);
        }
    });
});