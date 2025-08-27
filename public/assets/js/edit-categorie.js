
// image Input  
document.addEventListener("DOMContentLoaded", function () {
  const triggerBtn = document.getElementById('trigger-upload');
  const imageInput = document.getElementById('image-input');
  const previewImg = document.getElementById('preview-img');

  triggerBtn.addEventListener('click', function (e) {
    e.preventDefault();
    imageInput.click();
  });

  imageInput.addEventListener('change', function () {
    const file = this.files[0];
    if (file) {
      const reader = new FileReader();

      reader.onload = function (e) {
        previewImg.src = e.target.result;
      };

      reader.readAsDataURL(file);
    }
  });
});
