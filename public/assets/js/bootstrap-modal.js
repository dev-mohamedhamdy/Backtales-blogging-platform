//------ Modal Handling Start -------//

var adminModal = document.getElementById('generalModal');

// Ensure body style reset when modal trigger clicked
$('.btn-render-modal').on('click', function() {
    $('body').removeAttr('style');
});

// Populate modal content when it is shown
adminModal.addEventListener('show.bs.modal', function(event) {
    const button = event.relatedTarget; // Button that triggered the modal
    const adminName = button.getAttribute('data-admin-name');
    const adminId = button.getAttribute('data-admin-id');
    const messageText = button.getAttribute('data-message-modal');
    const headerText = button.getAttribute('data-header-modal');
    const btnClassAdd = button.getAttribute('data-btn-class-modal');
    const btnClassRemove = button.getAttribute('data-btn-class-rem-modal');
    const btnContent = button.getAttribute('data-btn-content-modal');

    // Modal elements
    const messageEl = adminModal.querySelector('#modalMessage');
    const headerEl = adminModal.querySelector('.modal-title');
    const btnConfirm = adminModal.querySelector('.btn-conferm-modal');

    // Update modal content dynamically
    messageEl.textContent = `${messageText} "${adminName}"`;
    headerEl.textContent = headerText;
    btnConfirm.classList.add(btnClassAdd);
    btnConfirm.classList.remove(btnClassRemove);
    btnConfirm.textContent = btnContent;
    btnConfirm.setAttribute('data-admin-id', adminId);
});

// Close modal programmatically
function closeModal() {
    bootstrap.Modal.getInstance(adminModal).hide();
}

//------ Modal Handling End -------//
