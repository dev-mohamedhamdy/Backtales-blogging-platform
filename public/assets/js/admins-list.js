//------ Delete Admin Modal Start -------//

// Get CSRF token from meta tag
const token = $('meta[name="csrf-token"]').attr('content');

document.querySelector(".btn-modal").onclick = function() {
    closeModal(); // Close the modal when button is clicked

    // Get the delete route URL from meta tag
    const delete_route = $('meta[name="admin-destroy"]').attr('content');

    // Get the admin ID from the button data attribute
    const id = this.getAttribute('data-x-id');

    // Make AJAX request to delete the admin
    $.ajax({
        url: delete_route,
        type: 'DELETE',
        data: {
            _token: token,
            id
        },
        success: function (response) {
            if(response){
                // Reload the admin table and pagination
                $("#adminsTableContainer").load(window.location.pathname + " #adminsTableContainer > *");
                $(".card-pagination").load(window.location.pathname + " .card-pagination > *");

                // Update the page parameter in URL after 1 second
                setTimeout(() => {
                    const url = new URL(window.location);
                    url.searchParams.set('page', $('.pagination .page-item.active .page-link').first().text());
                    window.history.replaceState({}, '', url);
                }, 1000);

                // Show notification to the user
                laravelNotify(response.type, response.title, response.message)
            }
        },
        error: function (xhr) {
            console.log(xhr);
        }
    });
};
//------ Delete Admin Modal End -------//


//------ Document Ready Start -------//
$(document).ready(function() {

    //------ Update Admin Status Start -------//
    $(document).on('change', '#update_status', function() {
        const update_status_route = $('meta[name="admin-update-status"]').attr('content');
        const status = this.checked;
        const admin_id = this.getAttribute('data-x-id');
        let status_title = $(this).closest('tr').find('#status-title');

        // Update the text and classes of status label dynamically
        if(status == true){
            status_title.text('Active').removeClass('bg-danger text-danger').addClass('bg-success text-success');
        }else{
            status_title.text('Suspended').removeClass('bg-success text-success').addClass('bg-danger text-danger');
        }

        // Send AJAX request to update status in the backend
        $.ajax({
            url: update_status_route,
            type: 'PUT',
            data: {
                _token: token,
                id: admin_id,
                status
            },
            success: function(response){
                if(response){
                    // Reload the admin table and show notification
                    $("#adminsTableContainer").load(window.location.pathname + " #adminsTableContainer > *");
                    laravelNotify(response.type, response.title, response.message)
                }
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    });
    //------ Update Admin Status End -------//


    //------ Admin Pagination Start -------//
    $(document).on('click', '.pagination a', function(e){
        e.preventDefault();
        let pageUrl = $(this).attr('href');

        // Fetch new page content via AJAX
        $.ajax({
            url: pageUrl,
            type: 'GET',
            dataType: "html",
            success: function (response) {
                $('#adminTableDate').html(response); // Update table content
                window.history.pushState(null,'',pageUrl); // Update URL without reload
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    });
    //------ Admin Pagination End -------//


    //------ Admin Search Start -------//
    let route = new URL(window.location.href);

    // Function to fetch admin table based on search or pagination
    function fetchAdmin(url, method, search_text){
        $.ajax({
            url: url,
            type: method,
            success: function (response) {     
                $('#adminTableDate').html(response);
                if(search_text){
                    window.history.pushState(null,'',route.href);
                }else{
                    route.searchParams.delete('search');
                    window.history.pushState(null, '', route);
                    $('#btn-search-reset').addClass('d-none');
                }
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    }

    // Search button click
    $(document).on('click', '#btn-search', function(e){
        e.preventDefault();
        let search_text = $('#admin-search').val().trim();
        route.searchParams.set('search', search_text);
        fetchAdmin(route.href,'GET',search_text);
    });

    // Search reset button click
    $(document).on('click','#btn-search-reset', function(){
        $('#btn-search-reset').addClass('d-none');
        route.searchParams.delete('search');
        window.history.pushState(null, '', route);
        fetchAdmin(route.href,'GET',null);
    });

    // Pre-fill search input if 'search' exists in URL
    const params = new URLSearchParams(window.location.search);
    if (params.has('search')) {
        $('#admin-search').val(params.get('search'));
    }

    // Show/hide reset button based on input value
    $(document).on('input', '#admin-search', function () {
        const params = new URLSearchParams(window.location.search);
        this.value.trim() == '' && params.has('search') == false 
            ? $('#btn-search-reset').addClass('d-none') 
            : $('#btn-search-reset').removeClass('d-none');
    });

    if($('#admin-search').val().trim() != '') $('#btn-search-reset').removeClass('d-none');

    $(document).on('click','#btn-search-reset', function(){
        $('#btn-search-reset').addClass('d-none');
    });
    //------ Admin Search End -------//
});
//------ Document Ready End -------//
