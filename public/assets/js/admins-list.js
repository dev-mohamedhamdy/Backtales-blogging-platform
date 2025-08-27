// model
var adminModal = document.getElementById('deleteAdminModal');

adminModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var adminId = button.getAttribute('data-admin-id');
    var adminName = button.getAttribute('data-admin-name');

    // update ms in the model
    var message = adminModal.querySelector('#deleteAdminMessage');
    message.textContent = `Are you sure you want to delete admin "${adminName}"`;

	document.querySelector(".admin_delete").onclick = function() {
	console.log("Delete admin id = " + adminId);

	this.blur();
	bootstrap.Modal.getInstance(document.getElementById('deleteAdminModal')).hide();
	};

});