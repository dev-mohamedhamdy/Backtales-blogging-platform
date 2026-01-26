$(document).ready(function(){
    /* =======================
     * Helpers
     ======================= */
         
    // Get CSRF token from meta tag
    const token = $('meta[name="csrf-token"]').attr('content');

    function getCurrentUrl() {
        return new URL(window.location.href);
    }

    function fetchAdmins(url) {
        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                $('#users-table').html(response.body);
                window.history.pushState(null, '', url);
                // Show message if no pending requests
                $('.board-message').addClass('d-none')
                if(response.hasUsers){
                    setTimeout(() => $('.board-message').removeClass('d-none'), 500);
                }
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    }

    //------ Delete Admin Modal Start -------//
    document.querySelector(".btn-modal").onclick = function() {
        closeModal(); // Close the modal when button is clicked

        // Get the delete route URL from meta tag
        const delete_route = $('meta[name="user-destroy"]').attr('content');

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
                    $("#usersTableContainer").load(window.location.pathname + " #usersTableContainer > *");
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
    $(document).on('click', '#update-status', function() {        
        const update_status_route = $('meta[name="user-update-status"]').attr('content');
        const status = this.getAttribute('data-x-status');
        const user_id = this.getAttribute('data-x-id');
        let tr = $(this).closest('tr');

        // Update the text and classes of status elements dynamically 
        let lang = window.location.pathname.split('/')[1];
        let banText = lang == 'en' ? 'Ban' : 'حظر';
        let unbanText = lang == 'en' ? 'Unban' : 'إلغاء الحظر'; 
        if(status === 'ban'){
            tr.find('#status-title').text(unbanText).removeClass('bg-danger text-danger').addClass('bg-success text-success');
            tr.find('#update-status').attr('data-x-status', 'unban')
            tr.find('#status-icon').removeClass('text-danger bi-ban-fill').addClass('bi-slash-circle');
        } else {
            tr.find('#status-title').text(banText).removeClass('bg-success text-success').addClass('bg-danger text-danger');
            tr.find('#update-status').attr('data-x-status', 'ban')
            tr.find('#status-icon').removeClass('bi-slash-circle').addClass('text-danger bi-ban-fill');
        }

        // Send AJAX request to update status in the backend
        $.ajax({
            url: update_status_route,
            type: 'PUT',
            data: {
                _token: token,
                id: user_id,
                status
            },
            success: function(response){
                if(response){
                    // Show notification to the user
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