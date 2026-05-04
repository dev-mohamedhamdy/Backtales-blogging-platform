


Object.keys(helpData).forEach(key => {
    let cat = helpData[key];

    $('#help-categories').append(`
        <div class="col-6 col-md-3">
            <div class="card border-0 shadow-sm text-center p-3 h-100 hover-shadow help-category"
                 data-category="${key}">
                <i class="bi ${cat.icon} fs-2 text-${cat.color} mb-2"></i>
                <h6 class="mb-0">${cat.title}</h6>
            </div>
        </div>
    `);
});


$(document).on('click', '.help-category', function () {
    $('.help-category').removeClass('active');
    $(this).addClass('active');

    let category = $(this).data('category');

    let container = $('#help-topics-container');
    container.html('');

    helpData[category].items.forEach((item, index) => {

        let id = category + index;

        container.append(`
            <div class="accordion mb-2">
                <div class="accordion-item border-0 rounded-3 overflow-hidden">

                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapse-${id}">
                            ${item.q}
                        </button>
                    </h2>

                    <div id="collapse-${id}" class="accordion-collapse collapse">
                        <div class="accordion-body text-muted">
                            ${item.a}
                        </div>
                    </div>

                </div>
            </div>
        `);
    });
    document.getElementById('help-topics-section').scrollIntoView({ behavior: 'smooth', block: 'start' });
});