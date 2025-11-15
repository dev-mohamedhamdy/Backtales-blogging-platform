$(document).ready(function() {

    //------ Admin Pagination Start -------//
    $(document).on('click', '.pagination a', function(e){
        e.preventDefault();
        let pageUrl = $(this).attr('href');

        $.ajax({
            url: pageUrl,
            type: 'GET',
            dataType: 'html',
            success: function(response) {
                $('#adminRequestsTable').html(response);
                window.history.pushState(null, '', pageUrl); // Update URL without reload
            },
            error: function(xhr) {
                console.log(xhr);
            }
        });
    });
    //------ Admin Pagination End -------//


    //------ Admin Search Start -------//
    let route = new URL(window.location.href);

    function fetchAdmin(url, method, search_text){
        $.ajax({
            url: url,
            type: method,
            success: function(response) {
                $('#adminRequestsTable').html(response);

                if(search_text){
                    window.history.pushState(null, '', route.href);
                } else {
                    route.searchParams.delete('search');
                    window.history.pushState(null, '', route);
                    $('#btn-search-reset').addClass('d-none');
                }
            },
            error: function(xhr) {
                console.log(xhr);
            }
        });
    }

    // Search button click
    $(document).on('click', '#btn-search', function(e){
        e.preventDefault();
        let search_text = $('#admin-search').val().trim();
        route.searchParams.set('search', search_text);
        fetchAdmin(route.href, 'GET', search_text);
    });

    // Reset search
    $(document).on('click', '#btn-search-reset', function(){
        $('#btn-search-reset').addClass('d-none');
        route.searchParams.delete('search');
        window.history.pushState(null, '', route);
        fetchAdmin(route.href, 'GET', null);
    });

    // Pre-fill search input from URL
    const params = new URLSearchParams(window.location.search);
    if(params.has('search')) $('#admin-search').val(params.get('search'));

    // Toggle reset button visibility based on input
    $(document).on('input', '#admin-search', function(){
        const params = new URLSearchParams(window.location.search);
        if(this.value.trim() === '' && !params.has('search')) {
            $('#btn-search-reset').addClass('d-none');
        } else {
            $('#btn-search-reset').removeClass('d-none');
        }
    });

    if($('#admin-search').val().trim() !== '') $('#btn-search-reset').removeClass('d-none');
    //------ Admin Search End -------//


    //------ Admin Accept & Reject Start -------//
    $(document).on('click', '.btn-modal', function(){
        const url = $('meta[name="admin-requests-management"]').attr('content');
        const token = $('meta[name="csrf-token"]').attr('content');
        const adminId = $(this).attr('data-admin-id');
        const hasAccepted = $(this).text().trim() === "Accept";

        $.ajax({
            url,
            type: 'PUT',
            data: {
                _token: token,
                id: adminId,
                hasAccepted
            },
            success: function(response) {
                if(response){
                    // Reload table and pagination
                    $("#adminRequestsTable tbody").load("/dashboard/admin/requests/list tbody > *");
                    $(".card-pagination").load("/dashboard/admin/requests/list .card-pagination > *");

                    // Update current page in URL
                    setTimeout(() => {
                        const url = new URL(window.location);
                        url.searchParams.set('page', $('.pagination .page-item.active .page-link').first().text());
                        window.history.replaceState({}, '', url);
                    }, 1000);

                    // Show notification
                    laravelNotify(response.type, response.title, response.message);

                    // Show message if no pending requests
                    if(!response.hasAdminRequest){
                        setTimeout(() => $('.board-message').removeClass('d-none'), 500);
                    }
                }
            },
            error: function(xhr) {
                console.log(xhr);
            }
        });

        closeModal();
    });
    //------ Admin Accept & Reject End -------//
});
