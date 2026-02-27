$(document).ready(function () {
    /* =======================
     * Helpers
     ======================= */
    function getCurrentUrl() {
        return new URL(window.location.href);
    }

    const PAGINATIONS = {
        'tab-2-1': { pageParam: 'liked_page',  container: '#liked-container'  },
        'tab-2-2': { pageParam: 'shares_page', container: '#shares-container' },
        'tab-2-3': { pageParam: 'saved_page',  container: '#saved-container'  },
    };

    function findTabPaneIdFromLink(linkEl) {
        return $(linkEl).closest('.tab-pane').attr('id');
    }

    function fetchTabContent(url, tabPaneId) {
        const cfg = PAGINATIONS[tabPaneId];
        if (!cfg) return;

        $.ajax({
            url: url,
            type: 'GET',
            success: function (response) {
                const $html = $('<div>').html(response);
                const newHtml = $html.find(cfg.container).html();

                $(cfg.container).html(newHtml);

                window.history.pushState(null, '', url);
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    }

    /* =======================
     * Pagination (3 paginations)
     ======================= */
    $(document).on('click', '.tab-pane .pagination a', function (e) {
        e.preventDefault();

        const tabPaneId = findTabPaneIdFromLink(this);
        const cfg = PAGINATIONS[tabPaneId];
        if (!cfg) return;

        const hrefUrl = new URL(this.href);
        const pageValue = hrefUrl.searchParams.get(cfg.pageParam);

        const route = getCurrentUrl();
        route.searchParams.set(cfg.pageParam, pageValue);

        fetchTabContent(route.href, tabPaneId);
    });

});