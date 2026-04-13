$(document).ready(function(){   
     /* =======================
     * Helpers
     ======================= */

    function currentUrl() {
        return new URL(window.location.href);
    }


    function fetchPosts(url) {
        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                $('.subscribers-container').html(response); 
                window.history.pushState(null, '', url);
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    } 

    /* =======================
     * Pagination
     ======================= */

    $(document).on('click', '.pagination a', function (e) {
        e.preventDefault();

        let page     = new URL($(this).attr('href')).searchParams.get('page');
        let route    = currentUrl();

        route.searchParams.set('page', page);

        fetchPosts(route.href);
    });

    /* =======================
     * Sort
     ======================= */

    $(document).on('input','#sort-select', function () {
        let route = currentUrl();
        let sort  = $(this).val();

        if(sort === "") {
            console.log('ys');
            
            route.searchParams.delete('sort');
        } else {
            route.searchParams.set('sort', sort);
        }

        route.searchParams.delete('page');

        fetchPosts(route.href); 
    });

    /* =======================
     * Delete
     ======================= */
    $(document).on('click','.btn-modal',function(){
        closeModal();
        const subscription_destroy = $('meta[name="subscription_destroy"]').attr('content');
        let email = $(this).attr('data-x-id');
        let targetBtn = $(`button[data-x-id="${email}"]`)
        
        $.ajax({
            url: subscription_destroy,
            type: 'DELETE',
            headers: {
                'data-response': true,
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: { email },
            success: function (response) {                
                if(response.status){
                    let item = targetBtn.closest('tr');
                    item.fadeOut(300, function() {
                        $('.subscribers-container').load(window.location.href+ ' .subscribers-table');
                        if($('tbody').find('tr').length == 0){
                            $('.board-message').removeClass('d-none');
                        }
                    });
                };
                laravelNotify(response.type, response.title, response.message);
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    })
});