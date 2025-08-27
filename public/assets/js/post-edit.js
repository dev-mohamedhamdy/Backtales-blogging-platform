
const tagBox = document.getElementById("tag-box");
const input = document.getElementById("tag-input-field");
const tags = [];
function renderTags() {
  tagBox.querySelectorAll(".tag").forEach(tag => tag.remove());
  tags.forEach((tag, index) => {
    const tagEl = document.createElement("span");
    tagEl.className = "tag";
    tagEl.innerHTML = `<span class="remove-tag" title="حذف">&times;</span>${tag}`;
    tagEl.querySelector(".remove-tag").onclick = () => {
      tags.splice(index, 1);
      removeHiddenInput(tag);
      renderTags();
    };
    tagBox.insertBefore(tagEl, input);
  });
}
function addHiddenInput(tag) {
  const hiddenInput = document.createElement('input');
  hiddenInput.type = 'hidden';
  hiddenInput.name = 'tags[]';
  hiddenInput.value = tag;
  tagBox.appendChild(hiddenInput);
}
function removeHiddenInput(tag) {
  const inputs = tagBox.querySelectorAll('input[type="hidden"]');
  inputs.forEach(input => {
    if (input.value === tag) input.remove();
  });
}
input.addEventListener("input", function () {
  this.value = this.value.replace(/[^a-zA-Z0-9_]/g, '');
});
input.addEventListener("keydown", function (e) {
  if ((e.key === "Enter" || e.key === ",") && input.value.trim() !== "") {
    e.preventDefault();
    let newTag = input.value.trim().toLowerCase().replace(/,+$/, "");
    if (newTag && !tags.includes(newTag) && tags.length < 14) {
      tags.push(newTag);
      addHiddenInput(newTag);
      renderTags();
    }
    input.value = "";
  }
});

document.querySelectorAll('#tag-box .tag').forEach(el => {
  const tagText = el.textContent.replace('×', '').trim().toLowerCase();
  if (tagText && !tags.includes(tagText)) {
    tags.push(tagText);
  }
});
renderTags();

// editor
var postForm = document.querySelector('#post-form');

postForm.addEventListener('submit', function () {
  var hiddenInputEn = document.querySelector('#hidden-input-en');
  var hiddenInputAr = document.querySelector('#hidden-input-ar');

  if (hiddenInputEn) {
    hiddenInputEn.value = document.querySelector('#quilleditor-en').innerHTML;    
  }

  if (hiddenInputAr) {
    hiddenInputAr.value = document.querySelector('#quilleditor-ar').innerHTML;    
  }
});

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


