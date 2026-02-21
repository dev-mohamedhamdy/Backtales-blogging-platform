page = 1;
$('#load-more').on('click', function(){
    $(this).attr('disabled', true)
    $.ajax({
        url: window.location.href,
        type: 'GET',
        data: {
            page: ++page,
        },
        success: function(response){
            $('.posts-container').append(response.body);
            if(response.isLastPage){
                $('#load-more').addClass('d-none');
            }
            $('#load-more').attr('disabled', false);
        },
        error: function(xhr){
            console.log(xhr);
        }
    })
    
})