// image Input  
function viewImage(triggerBtn, imageInput, previewImg){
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
}

document.addEventListener("DOMContentLoaded", function () {
  viewImage(
    document.getElementById('trigger-upload'),
    document.getElementById('image-input'),
    document.getElementById('preview-img')
  );

  viewImage(
    document.getElementById('trigger-upload-light'),
    document.getElementById('image-input-light'),
    document.getElementById('preview-img-light')
  );

  viewImage(
    document.getElementById('trigger-favicon'),
    document.getElementById('input-favicon'),
    document.getElementById('image-favicon')
  );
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
