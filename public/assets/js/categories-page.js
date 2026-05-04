
$(document).on('click', '.categories-list > a', function (e) {
    e.preventDefault()
    let targetUrl = $(this).attr('href')
    $('.categories-list > a').removeClass('active-category');
    $(this).addClass('active-category');

    if(window.location.href !== targetUrl){
        $.ajax({
            url: targetUrl,
            type: 'GET',
            beforeSend: function () {
                $('.page-loader').removeClass('d-none');
            },
            complete: function () {
                $('.page-loader').addClass('d-none');
            },
            success: function(response){
                history.pushState({}, '', targetUrl);                
                $('.body').html(response);
            },
            error: function(xhr){
                console.log(xhr);                                                                                 
            }
        });
    }  
});

$(document).on('click', '.pagination a', function (e) {
    e.preventDefault()
    let targetUrl = $(this).attr('href')
    $('.page-loader').removeClass('d-none');
    
    $.ajax({
        url: targetUrl,
        type: 'GET',
        success: function(response){
            history.pushState({}, '', targetUrl);                
            $('.body').html(response);
            $('.page-loader').addClass('d-none');
            window.scrollTo({ top: 0, behavior: 'smooth' });
        },
        error: function(xhr){
            console.log(xhr);                                                                                 
        }
    });
});
