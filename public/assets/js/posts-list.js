$(document).ready(function () {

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
                let postsCount = response.count < 10 ? '0' + response.count : response.count;
                $('.posts-count').text(postsCount);
                $('#posts-container').html(response.body); 
                if(response.count == 0){
                    setTimeout(() => $('.board-message').removeClass('d-none'), 500);
                }
                window.history.pushState(null, '', url);
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    }

    /* =======================
     * Post Delete
     ======================= */

    const token = $('meta[name="csrf-token"]').attr('content');

    $(document).on('click', '.btn-modal', function () {
        closeModal();

        const route = $('meta[name="post-destroy"]').attr('content');
        const adminId = $('meta[name="admin-id"]').attr('content');
        const postId = $(this).attr('data-x-id');

        $.ajax({
            url: route,
            type: 'DELETE',
            data: { _token: token, id: postId, admin_id: adminId },
            success: function (response) {
                if (response?.type === 'success') {
                    fetchPosts(window.location.href);
                }
                laravelNotify(response.type, response.title, response.message);
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    });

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
     * Search
     ======================= */

    // Prefill search input
    let params = new URLSearchParams(window.location.search);
    if (params.has('search')) {
        $('#post-search').val(params.get('search'));
        $('#btn-search-reset').removeClass('d-none');
    }

    // Show/hide reset button based on input value
    $(document).on('input', '#post-search', function () {
        const params = new URLSearchParams(window.location.search);
        this.value.trim() == '' && params.has('search') == false 
            ? $('#btn-search-reset').addClass('d-none') 
            : $('#btn-search-reset').removeClass('d-none');
    });

    $(document).on('click', '#btn-search', function (e) {
        e.preventDefault();

        let route = currentUrl();
        let value = $('#post-search').val().trim();

        if (value !== '') {
            route.searchParams.set('search', value);
            $('#btn-search-reset').removeClass('d-none');
        }

        route.searchParams.delete('page');

        fetchPosts(route.href);
    });

    $(document).on('click', '#btn-search-reset', function () {
        let route = currentUrl();

        route.searchParams.delete('search');
        route.searchParams.delete('page');

        $('#post-search').val('');
        $('#btn-search-reset').addClass('d-none');

        fetchPosts(route.href);
    });

    /* =======================
     * Sort
     ======================= */

    $('#sort-select').on('input', function () {
        let route = currentUrl();
        let sort  = $(this).val();

        if(sort === "") {
            route.searchParams.delete('sort');
        } else {
            route.searchParams.set('sort', sort);
        }

        route.searchParams.delete('page');

        fetchPosts(route.href); 
    });
});
