// model
var postModal = document.getElementById('deletePostModal');

postModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var postId = button.getAttribute('data-post-id');
    var postName = button.getAttribute('data-post-name');

    // update ms in the model
    var message = postModal.querySelector('#deletePostMessage');
    message.textContent = `Are you sure you want to delete the post by "${postName}"`;

	document.querySelector(".post_delete").onclick = function() {
	console.log("Delete post id = " + postId);

	this.blur();
	bootstrap.Modal.getInstance(document.getElementById('deletePostModal')).hide();
	};



});