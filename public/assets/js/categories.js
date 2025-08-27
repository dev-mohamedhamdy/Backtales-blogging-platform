// model
var categoryModal = document.getElementById('deleteCategoryModal');

categoryModal.addEventListener('show.bs.modal', function (event) {
    var button = event.relatedTarget;
    var categoryId = button.getAttribute('data-category-id');
    var categoryName = button.getAttribute('data-category-name');

    // update ms in the model
    var message = categoryModal.querySelector('#deleteCategoryMessage');
    message.textContent = `Are you sure you want to delete this item? "${categoryName}"`;


	document.querySelector(".delete_category").onclick = function() {
	console.log("Delete category id = " + categoryId);
	this.blur();
	bootstrap.Modal.getInstance(document.getElementById('deleteCategoryModal')).hide();
	};

	document.querySelector(".delete_category_with_articles").onclick = function() {
	console.log("Delete category and all articales id = " + categoryId);
    message.textContent = "";
	this.blur();
	bootstrap.Modal.getInstance(document.getElementById('deleteCategoryModal')).hide();
	};


});