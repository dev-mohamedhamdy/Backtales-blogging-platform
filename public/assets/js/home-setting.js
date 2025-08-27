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

    document.getElementById("imageUpload").addEventListener("change", function (event) {
    const file = event.target.files[0];
    const img = document.getElementById("previewImage");

    if (file) {
      const reader = new FileReader();
      reader.onload = function (e) {
        img.src = e.target.result;
      };
      reader.readAsDataURL(file);
    }
  });