$(document).on('click', '.pagination a', function (e) {
    e.preventDefault()
    let targetUrl = $(this).attr('href')
    
    $('.page-loader').removeClass('d-none');
    
    $.ajax({
        url: targetUrl,
        type: 'GET',
        success: function(response){
            history.pushState({}, '', targetUrl);                            
            $('.posts-body').html(response);
            $('.page-loader').addClass('d-none');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        error: function(xhr){
            console.log(xhr);                                                                                 
        }
    });
});