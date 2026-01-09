document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".form-check-input").forEach(function (checkbox) {
      const section = checkbox.closest("section");
      const container = section.querySelector("div.container");

      container.classList.add("smooth-hide");

      checkbox.addEventListener("change", function () {
        container.classList.toggle("hidden", !this.checked);
      });
    });
});
$(document).ready(function(){
  
    const input = document.getElementById('imageUpload');
    const preview = document.getElementById('previewImage');
    let uploadImage = document.getElementById('upload-image');
    const deleteBtn = document.getElementById('x-icon');
    const defaultImage = document.querySelector('meta[name="default-image"]').getAttribute('content');
    
    input.addEventListener('change', () => {
      const file = input.files[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = e => {
          preview.src = e.target.result;
        };
        reader.readAsDataURL(file);
        deleteBtn.classList.remove('d-none');
      }
    });
  
    deleteBtn.addEventListener('click', () => {
      input.value = '';
      preview.src = defaultImage;
      deleteBtn.classList.add('d-none');
    });
    
    if(defaultImage != preview.src){
      deleteBtn.classList.remove('d-none');
    }
});

