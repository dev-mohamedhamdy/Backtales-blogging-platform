// image Input  

document.addEventListener("DOMContentLoaded", function () {
  const imageInput = document.getElementById('image-input');
  const previewImg = document.getElementById('preview-img');
  const removeBtn = document.getElementById('remove-btn');
  const removeLink = document.getElementById('remove-image');

  imageInput.addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();

      reader.onload = function (e) {
        previewImg.src = e.target.result;
        previewImg.style.display = 'block';
        removeBtn.style.display = 'block';
      };

      reader.readAsDataURL(file);
    }
  });

  removeLink.addEventListener('click', function (e) {
    e.preventDefault();

    previewImg.style.display = 'none';
    removeBtn.style.display = 'none';
    imageInput.value = ""; 
  });
});