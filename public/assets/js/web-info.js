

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

// checkbox social media
document.querySelectorAll('.input-group').forEach(group => {
  const checkbox = group.querySelector('input[type="checkbox"]');
  const inputField = group.querySelector('input[type="text"], textarea');

  checkbox.addEventListener('change', function () {
    if (this.checked) {
      inputField.disabled = false;
    } else {
      inputField.value = null;
      inputField.disabled = true;
    }
  });

  if (!checkbox.checked) {
    inputField.value = null;
    inputField.disabled = true;
  }
});
