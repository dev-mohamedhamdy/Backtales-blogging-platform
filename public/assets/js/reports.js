$(document).ready(function(){
    // ban
    $(document).on('click', '.ban-btn', function(){
        const update_status_route = $('meta[name="user-update-status"]').attr('content');
        const _token = $('meta[name="csrf-token"]').attr('content');
        let userId = $(this).attr('x-user-id');
        let status = $(this).attr('data-x-status');

        // Update the text and classes of status elements dynamically 
        let lang = window.location.pathname.split('/')[1];
        let banText = lang == 'en' ? 'Ban' : 'حظر';
        let unbanText = lang == 'en' ? 'Unban' : 'إلغاء الحظر'; 
        if(status === 'unban'){
            $(`button[x-user-id="${userId}"]`).attr('data-x-status', 'ban')
            $(`button[x-user-id="${userId}"]`).text(unbanText).removeClass('btn-danger').addClass('btn-success');
        } 
        if(status === 'ban'){
            $(`button[x-user-id="${userId}"]`).attr('data-x-status', 'unban')
            $(`button[x-user-id="${userId}"]`).text(banText).removeClass('btn-success').addClass('btn-danger');
        }        
        // Send AJAX request to update status in the backend
        $.ajax({
            url: update_status_route,
            type: 'PUT',
            data: {
                _token,
                id: userId,
                status
            },
            error: function (xhr) {
                console.log(xhr);
            }
        });
    });

    $(document).on('click', '.btn-modal',function(){
        const _token = $('meta[name="csrf-token"]').attr('content');
        let id = $(this).attr('data-x-id');
        let type = $(this).attr('data-x-submit');
        let targetBtn = $(`button[data-x-id="${id}"]`);
        if(type == 'ignore-report'){
            const reports_ignore_report = $('meta[name="reports-ignore-report"]').attr('content');

            $.ajax({
                type:'DELETE',
                url:reports_ignore_report,
                data:{
                    _token,
                    id
                },
                beforeSend: function () {
                    targetBtn.find('.ignore-content').addClass('d-none');
                    targetBtn.find('.ignore-loading').removeClass('d-none');
                    targetBtn.prop('disabled', true);
                },
                complete: function () {
                    targetBtn.find('.ignore-content').removeClass('d-none');
                    targetBtn.find('.ignore-loading').addClass('d-none');
                    targetBtn.prop('disabled', false);
                },
                success: function(response){        
                    if(response){
                        if(response.status){
                            let item = targetBtn.closest('.report-item');
                            
                            item.fadeOut(400, function() {
                                $(this).remove(); 
                                
                                let reportsCount = $('.reports').find('.report-item').length;

                                let latestCount = parseInt($('.reports-count').first().text().trim()) || 0;
                                let newCount = Math.max(0, latestCount - 1);
                                
                                $('.reports-count').text(newCount);
                                $('.reports-count-nav').text(newCount);

                                if(reportsCount === 0){
                                    $('.reports-count-container').addClass('bg-success-subtle text-success').removeClass('bg-danger-subtle text-danger');
                                    $('.notif-badge').addClass('d-none');
                                    $('.reports-count-nav').addClass('d-none');
                                    $('.no-reports-board').removeClass('d-none');
                                }
                            });
                        }
                        laravelNotify(response.type, response.title, response.message);
                    }                                
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });
        }
        if(type == 'delete-comment'){
            const reports_delete_comment = $('meta[name="reports-delete-comment"]').attr('content');   
            $.ajax({
                type:'DELETE',
                url:reports_delete_comment,
                data:{
                    _token,
                    id
                },
                beforeSend: function () {
                    targetBtn.find('.delete-content').addClass('d-none');
                    targetBtn.find('.delete-loading').removeClass('d-none');
                    targetBtn.prop('disabled', true);
                },
                complete: function () {
                    targetBtn.find('.delete-content').removeClass('d-none');
                    targetBtn.find('.delete-loading').addClass('d-none');
                    targetBtn.prop('disabled', false);
                },
                success: function(response){        
                    if(response){
                        if(response.status){
                            let item = targetBtn.closest('.report-item');
                            
                            item.fadeOut(400, function() {
                                $(this).remove(); 
                                
                                let reportsCount = $('.reports').find('.report-item').length;

                                let latestCount = parseInt($('.reports-count').first().text().trim()) || 0;
                                let newCount = Math.max(0, latestCount - 1);
                                
                                $('.reports-count').text(newCount);
                                $('.reports-count-nav').text(newCount);

                                if(reportsCount === 0){
                                    $('.reports-count-container').addClass('bg-success-subtle text-success').removeClass('bg-danger-subtle text-danger');
                                    $('.notif-badge').addClass('d-none');
                                    $('.reports-count-nav').addClass('d-none');
                                    $('.no-reports-board').removeClass('d-none');
                                }
                            });
                        }
                        laravelNotify(response.type, response.title, response.message);
                    }                                
                },
                error: function(xhr){
                    console.log(xhr);
                }
            });
        }
        closeModal();
    });
});