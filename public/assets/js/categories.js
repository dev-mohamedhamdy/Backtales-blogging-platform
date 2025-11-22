$(document).ready(function(){
    // Attach click event to buttons with class 'btn-modal'
    $('.btn-modal').on('click', function(){
        closeModal(); // Close any open modal when button is clicked

        // Get the destroy route and CSRF token from meta tags
        const destroyRoute = $("meta[name='category-destroy']").attr('content');
        const token = $('meta[name="csrf-token"]').attr('content');

        // Get the category ID from data attribute
        let categoryId = $(this).attr('data-x-id');
        
        // Send AJAX request to delete the category
        $.ajax({
            url: destroyRoute,
            method: 'DELETE',
            data: {
                _token: token,
                id: categoryId
            },
            success: function(response){
                if(response){
                    // If deletion was successful, reload only the categories container
                    if(response.type == 'success'){
                        $('.categories-container').load(window.location.pathname + ' .categories-container > *');
                    }
                    // Show a notification using Laravel Notify
                    laravelNotify(response.type, response.title, response.message);
                }
            },
            error: function(xhr){
                // Log any errors to the console
                console.log(xhr);
            }
        });
    });
});