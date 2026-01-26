$(document).ready(function () {

    /* =======================
     * Helpers
     ======================= */
    function getCurrentUrl() {
        return new URL(window.location.href);
    }

    function fetchAdmins(url) {
        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                $('#adminTableDate').html(response.body);
                window.history.pushState(null, '', url);
                // Show message if no pending requests
                $('.board-message').addClass('d-none')
                if(response.hasAdminRequest){
                    setTimeout(() => $('.board-message').removeClass('d-none'), 500);
                }
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    }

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
                    fetchAdmins(window.location.href);

                    const url = new URL(window.location);
                    url.searchParams.set('page', $('.pagination .page-item.active .page-link').first().text());
                    window.history.replaceState({}, '', url);

                    // Reload the admin table and pagination
                    $("#adminsTableContainer").load(window.location.pathname + " #adminsTableContainer > *");
                    $(".card-pagination").load(window.location.pathname + " .card-pagination > *");

                    // Show notification to the user
                    laravelNotify(response.type, response.title, response.message);
                }
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    };
    //------ Delete Admin Modal End -------//

    //------ Update Admin Status Start -------//
    $(document).on('change', '#update_status', function() {
        const update_status_route = $('meta[name="admin-update-status"]').attr('content');
        const status = this.checked;
        const admin_id = this.getAttribute('data-x-id');
        let status_title = $(this).closest('tr').find('#status-title');
        let lang = window.location.pathname.split('/')[1];
        let activeText = lang == 'en' ? 'Active' : 'نشط';
        let suspendedText = lang == 'en' ? 'Suspended' : 'موقوف';

        // Update the text and classes of status label dynamically
        if(status === true){
            status_title.text(activeText).removeClass('bg-danger text-danger').addClass('bg-success text-success');
        } else {
            status_title.text(suspendedText).removeClass('bg-success text-success').addClass('bg-danger text-danger');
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
                    laravelNotify(response.type, response.title, response.message);
                }
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    });
    //------ Update Admin Status End -------//

    /* =======================
     * Pagination
     ======================= */
    $(document).on('click', '.pagination a', function (e) {
        e.preventDefault();

        const page = new URL($(this).attr('href')).searchParams.get('page');
        let route = getCurrentUrl();

        route.searchParams.set('page', page);

        fetchAdmins(route.href);
    });

    /* =======================
     * Search
     ======================= */

    // Pre-fill search input
    const params = new URLSearchParams(window.location.search);
    if (params.has('search')) {
        $('#admin-search').val(params.get('search'));
        $('#btn-search-reset').removeClass('d-none');
    }

    // Search button
    $(document).on('click', '#btn-search', function (e) {
        e.preventDefault();

        let route = getCurrentUrl();
        let search = $('#admin-search').val().trim();

        if (search !== '') {
            route.searchParams.set('search', search);
            $('#btn-search-reset').removeClass('d-none');
        }

        route.searchParams.delete('page'); // reset pagination
        fetchAdmins(route.href);
    });

    // Reset search
    $(document).on('click', '#btn-search-reset', function () {
        let route = getCurrentUrl();
        route.searchParams.delete('search');
        route.searchParams.delete('page');
        
        $('#admin-search').val('');
        $('#btn-search-reset').addClass('d-none');
        
        fetchAdmins(route.href);
    });

    // Show/hide reset button based on input value
    $(document).on('input', '#admin-search', function () {
        const params = new URLSearchParams(window.location.search);
        this.value.trim() == '' && params.has('search') == false 
            ? $('#btn-search-reset').addClass('d-none') 
            : $('#btn-search-reset').removeClass('d-none');
    });

});
