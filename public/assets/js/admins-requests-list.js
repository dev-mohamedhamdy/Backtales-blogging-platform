$(document).ready(function () {

    /* =======================
     * Helpers
     ======================= */
    function currentUrl() {
        return new URL(window.location.href);
    }

    function fetchRequests(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'html',
            success: function (response) {
                $('#adminRequestsTable').html(response);
                window.history.pushState(null, '', url);
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    }

    /* =======================
     * Pagination (preserve search & page)
     ======================= */
    $(document).on('click', '.pagination a', function (e) {
        e.preventDefault();
        let page = new URL($(this).attr('href')).searchParams.get('page');
        let url  = currentUrl();
        url.searchParams.set('page', page);
        fetchRequests(url.href);
    });

    /* =======================
     * Search
     ======================= */
    const params = new URLSearchParams(window.location.search);

    // Prefill search input
    if (params.has('search')) {
        $('#admin-search').val(params.get('search'));
        $('#btn-search-reset').removeClass('d-none');
    }

    // Search button click
    $(document).on('click', '#btn-search', function (e) {
        e.preventDefault();
        let url    = currentUrl();
        let search = $('#admin-search').val().trim();

        if (search !== '') {
            url.searchParams.set('search', search);
            $('#btn-search-reset').removeClass('d-none');
        }

        url.searchParams.delete('page'); // reset pagination
        fetchRequests(url.href);
    });

    // Reset search
    $(document).on('click', '#btn-search-reset', function () {
        let url = currentUrl();
        url.searchParams.delete('search');
        url.searchParams.delete('page');

        $('#admin-search').val('');
        $('#btn-search-reset').addClass('d-none');

        fetchRequests(url.href);
    });

    // Show/hide reset button based on input value
    $(document).on('input', '#admin-search', function () {
        const params = new URLSearchParams(window.location.search);
        this.value.trim() == '' && params.has('search') == false 
            ? $('#btn-search-reset').addClass('d-none') 
            : $('#btn-search-reset').removeClass('d-none');
    });

    /* =======================
     * Accept / Reject
     ======================= */
    $(document).on('click', '.btn-modal', function(){
        const url = $('meta[name="admin-requests-management"]').attr('content');
        const token = $('meta[name="csrf-token"]').attr('content');
        const adminId = $(this).attr('data-x-id');
        const hasAccepted = $(this).attr('data-x-submit') == "accept";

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
                    $("#adminRequestsTable tbody").load(window.location.pathname + " tbody > *");
                    $(".card-pagination").load(window.location.pathname + " .card-pagination > *");

                    // Update current page in URL
                    setTimeout(() => {
                        const url = new URL(window.location);
                        url.searchParams.set('page', $('.pagination .page-item.active .page-link').first().text());
                        window.history.replaceState({}, '', url);
                    }, 1000);
                    // refresh table (keeps current search/page)
                    fetchRequests(window.location.href);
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
});
