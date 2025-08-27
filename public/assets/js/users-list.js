// model
var userModal = document.getElementById('deleteUserModal');

userModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var userId = button.getAttribute('data-user-id');
    var userName = button.getAttribute('data-user-name');

    // update ms in the model
    var message = userModal.querySelector('#deleteUserMessage');
    message.textContent = `Are you sure you want to delete user "${userName}"`;

	document.querySelector(".user_delete").onclick = function() {
	console.log("Delete user id = " + userId);

	this.blur();
	bootstrap.Modal.getInstance(document.getElementById('deleteUserModal')).hide();
	};

});