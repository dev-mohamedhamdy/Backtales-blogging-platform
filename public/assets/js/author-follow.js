$(document).ready(function () {

    function parseFormattedNumber(text) {
        text = (text || '').trim();

        if (text.includes('M')) return parseFloat(text) * 1000000;
        if (text.includes('K')) return parseFloat(text) * 1000;

        if (text.includes('مليون')) return parseFloat(text) * 1000000;
        if (text.includes('الف')) return parseFloat(text) * 1000;

        return Number(text);
    }

    function formatNumber(num) {
        const isEnglish = window.location.pathname.startsWith('/en');

        const M = isEnglish ? 'M' : ' مليون';
        const K = isEnglish ? 'K' : ' الف';

        if (num >= 1000000) {
            return (num / 1000000).toFixed(1).replace(/\.0$/, '') + M;
        }

        if (num >= 1000) {
            return (num / 1000).toFixed(1).replace(/\.0$/, '') + K;
        }

        return num;
    }

    // Follow
    $('#btn_follow').on('click', function () {
        let _token = $('meta[name="_token"]').attr('content');
        let author_id = $('#author_id').val();
        let follow_author = $('meta[name="follow_author"]').attr('content');
        let btn = $(this);
        let status = btn.data('status');
        let path = window.location.pathname.split('/');
        let followText = path[1] == 'en' ? 'Follow' : 'متابعة';
        let unFollowText = path[1] == 'en' ? 'Unfollow' : 'إلغاء المتابعة';                    

        let followersText = $('.followers_count').text();
        let followers = parseFormattedNumber(followersText);
        if($(this).hasClass('btn-follow')){
            status = !status;
            btn.data('status', status);
        }

        if (status) {
            btn.text(unFollowText).addClass('active-follow');
            if (!Number.isNaN(followers)) {
                followers += 1;
                $('.followers_count').text(formatNumber(followers));
            }

        } else {
            btn.text(followText).removeClass('active-follow');
            if (!Number.isNaN(followers)) {
                followers -= 1;

                followers = Math.max(0, followers);
                $('.followers_count').text(formatNumber(followers));
            }
        }

        $.ajax({
            url: follow_author,
            type: 'POST',
            data: {
                _token,
                author_id,
                status,
            },
            success: function(response){
                if(response.type == 'error'){
                    laravelNotify(response.type, response.title, response.message);
                    btn.prop('disabled', true);
                }
            },
            error: function (xhr) {
                console.log(xhr);
                let rollbackStatus = !status;

                btn.data('status', rollbackStatus);

                let path = window.location.pathname.split('/');
                if (rollbackStatus) {
                    let unFollowText = path[1] == 'en' ? 'Unfollow' : 'إلغاء المتابعة';                    
                    btn.text(unFollowText).addClass('active-follow');
                } else {
                    let followText = path[1] == 'en' ? 'Follow' : 'متابعة';
                    btn.text(followText).removeClass('active-follow');
                }

				if (!Number.isNaN(followers)) {
                    $('.followers_count').text(formatNumber(followers));
                }
            }
        });
    });

});
